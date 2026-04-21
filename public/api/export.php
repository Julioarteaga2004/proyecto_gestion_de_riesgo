<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

// ----------------------------------------------------------------
// Obtener reportes vía SP con filtros opcionales de fecha
// ----------------------------------------------------------------
function getReportsData(?string $startDate, ?string $endDate, array $fields = []): array
{
    $db     = Database::getInstance();
    $params = [];
    $types  = '';
    $where  = '';

    if ($startDate && $endDate) {
        $where    = "AND r.creado_en BETWEEN ? AND ?";
        $types   .= 'ss';
        $params[] = $startDate . ' 00:00:00';
        $params[] = $endDate   . ' 23:59:59';
    }

    $rows = $db->query(
        "SELECT r.id,
                r.descripcion,
                r.creado_en AS fecha_creacion,
                r.estado,
                GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipo_riesgo
         FROM reportes r
         LEFT JOIN reportes_tipos_riesgo rtr ON rtr.reporte_id = r.id
         LEFT JOIN tipos_riesgo tr           ON tr.id = rtr.tipo_riesgo_id
         WHERE 1=1 {$where}
         GROUP BY r.id, r.descripcion, r.creado_en, r.estado
         ORDER BY r.creado_en DESC",
        $types,
        $params
    );

    if (!empty($fields)) {
        $rows = array_map(fn($r) => array_intersect_key($r, array_flip($fields)), $rows);
    }

    return $rows;
}

// ----------------------------------------------------------------
// Estadísticas ejecutivas
// ----------------------------------------------------------------
function getExecutiveStats(?string $startDate, ?string $endDate): array
{
    $db     = Database::getInstance();
    $params = [];
    $types  = '';
    $where  = '';

    if ($startDate && $endDate) {
        $where    = "AND creado_en BETWEEN ? AND ?";
        $types   .= 'ss';
        $params[] = $startDate . ' 00:00:00';
        $params[] = $endDate   . ' 23:59:59';
    }

    $row = $db->queryOne(
        "SELECT
             COUNT(*)                                AS total,
             SUM(validado_por IS NOT NULL)           AS validados,
             SUM(estado = 'en_analisis')             AS en_analisis,
             SUM(prioridad IN ('alto','critico'))     AS prioritarios
         FROM reportes
         WHERE 1=1 {$where}",
        $types,
        $params
    );

    $total = (int) ($row['total'] ?? 0);

    return [
        'periodo'  => ['inicio' => $startDate ?: 'Todo', 'fin' => $endDate ?: 'Todo'],
        'metricas' => [
            'total'        => $total,
            'validados'    => (int) ($row['validados']    ?? 0),
            'en_analisis'  => (int) ($row['en_analisis']  ?? 0),
            'prioritarios' => (int) ($row['prioritarios'] ?? 0),
        ],
        'tendencias' => [
            'tasa_validacion' => $total ? round(($row['validados'] / $total) * 100, 2) : 0,
            'tasa_prioridad'  => $total ? round(($row['prioritarios'] / $total) * 100, 2) : 0,
        ],
    ];
}



$action    = $_GET['action']     ?? 'executive';
$startDate = $_GET['start_date'] ?? null;
$endDate   = $_GET['end_date']   ?? null;

try {
    switch ($action) {
        case 'json':
            $fields = isset($_GET['fields']) ? explode(',', $_GET['fields']) : [];
            echo json_encode([
                'export_type' => 'json_api',
                'timestamp'   => date('Y-m-d H:i:s'),
                'data'        => getReportsData($startDate, $endDate, $fields),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;

        case 'executive':
            echo json_encode([
                'export_type' => 'executive_summary',
                'timestamp'   => date('Y-m-d H:i:s'),
                'summary'     => getExecutiveStats($startDate, $endDate),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;

        case 'operational':
            $data = getReportsData($startDate, $endDate);
            echo json_encode([
                'export_type' => 'operational_detail',
                'timestamp'   => date('Y-m-d H:i:s'),
                'total'       => count($data),
                'data'        => $data,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Acción no válida', 'available' => ['json', 'executive', 'operational']]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor.']);
}
