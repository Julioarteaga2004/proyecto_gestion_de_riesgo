<?php
header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';
require_once CONTROLLERS_DIR . '/ReportController.php';

// ----------------------------------------------------------------
// Acepta el orgId desde la ruta  →  sraro.duckdns.org/1/api/submit_report.php
// O desde query param como fallback →  ?empresa=1
// ----------------------------------------------------------------
function resolveOrgId(): int
{
    // 1. Intentar desde segmento de ruta
    $uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $segments = array_filter(explode('/', trim($uri, '/')));
    $segments = array_values($segments);

    // Buscar el primer segmento numérico puro
    foreach ($segments as $segment) {
        if (ctype_digit($segment)) {
            return (int) $segment;
        }
    }

    // 2. Fallback a query param ?empresa=, ?orgId=, ?org=
    if (isset($_GET['empresa'])) {
        return (int) $_GET['empresa'];
    }
    if (isset($_GET['orgId'])) {
        return (int) $_GET['orgId'];
    }
    if (isset($_GET['org'])) {
        return (int) $_GET['org'];
    }

    // 3. Fallback a POST body fields
    if (isset($_POST['empresa'])) {
        return (int) $_POST['empresa'];
    }
    if (isset($_POST['orgId'])) {
        return (int) $_POST['orgId'];
    }
    if (isset($_POST['org'])) {
        return (int) $_POST['org'];
    }

    // 4. Si no se recibe orgId, usar la primera organización activa como valor por defecto
    $db = Database::getInstance();
    $rows = $db->query('SELECT id FROM organizaciones WHERE activa = 1 ORDER BY id LIMIT 1');
    return isset($rows[0]['id']) ? (int) $rows[0]['id'] : 0;
}

$orgId = resolveOrgId();

if ($orgId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Organización no especificada en la URL.']);
    exit;
}

// Validar organización con SP
$db  = Database::getInstance();
$org = $db->callProcFetchOne('sp_organizaciones_obtener', 'i', [$orgId]);

if (!$org) {
    http_response_code(404);
    echo json_encode(['error' => 'Organización no encontrada.']);
    exit;
}

if (!$org['activa']) {
    http_response_code(403);
    echo json_encode(['error' => 'Organización inactiva.']);
    exit;
}

$controller = new ReportController($orgId);
$controller->submit();