<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

// ----------------------------------------------------------------
// Obtener logs mediante SP
// ----------------------------------------------------------------
function getAuditLogs(int $limit = 50, int $offset = 0, array $filters = []): array
{
    $db = Database::getInstance();

    // El SP acepta NULLs para omitir cada filtro
    $usuarioId   = null;
    $orgId       = null;
    $accion      = $filters['accion']      ?? null;
    $entidadTipo = null;
    $entidadId   = null;
    $fechaDesde  = isset($filters['fecha_desde']) ? $filters['fecha_desde'] . ' 00:00:00' : null;
    $fechaHasta  = isset($filters['fecha_hasta']) ? $filters['fecha_hasta'] . ' 23:59:59' : null;

    // Búsqueda por nombre de usuario
    $rows = $db->callProcFetchAll(
        'sp_bitacora_auditoria_listar',
        'iisiissii',
        [
            $usuarioId,
            $orgId,
            $accion,
            $entidadTipo,
            $entidadId,
            $fechaDesde,
            $fechaHasta,
            $limit,
            $offset,
        ]
    );

    // Filtro de texto libre sobre nombre de usuario (post-proceso)
    if (!empty($filters['usuario'])) {
        $buscar = strtolower($filters['usuario']);
        $rows   = array_filter($rows, function ($r) use ($buscar) {
            return str_contains(strtolower((string) ($r['usuario']       ?? '')), $buscar)
                || str_contains(strtolower((string) ($r['usuario_correo'] ?? '')), $buscar);
        });
        $rows = array_values($rows);
    }

    return $rows;
}

// ----------------------------------------------------------------
// Estadísticas del día (consulta directa 
// ----------------------------------------------------------------
function getAuditStats(): array
{
    $db    = Database::getInstance();
    $today = date('Y-m-d');

    $row = $db->queryOne(
        "SELECT
            COUNT(*)                                                              AS acciones_hoy,
            SUM(DATE(creado_en) = ? AND accion LIKE '%login%')                   AS inicios_sesion_hoy,
            SUM(DATE(creado_en) = ? AND accion LIKE '%reporte%')                 AS reportes_hoy,
            SUM(DATE(creado_en) = ? AND (accion LIKE '%usuario%'
                                      OR accion LIKE '%rol%'))                   AS cambios_usuario_hoy,
            SUM(DATE(creado_en) = ? AND accion LIKE '%alerta%')                  AS alertas_hoy
         FROM bitacora_auditoria
         WHERE DATE(creado_en) = ?",
        'sssss',
        [$today, $today, $today, $today, $today]
    );

    return $row ?? [
        'acciones_hoy'       => 0,
        'inicios_sesion_hoy' => 0,
        'reportes_hoy'       => 0,
        'cambios_usuario_hoy'=> 0,
        'alertas_hoy'        => 0,
    ];
}

$action = $_GET['action'] ?? 'logs';

try {
    switch ($action) {
        case 'logs':
            $filters = array_intersect_key(
                $_GET,
                array_flip(['usuario', 'accion', 'estado', 'fecha_desde', 'fecha_hasta'])
            );
            echo json_encode([
                'logs'       => getAuditLogs((int)($_GET['limit'] ?? 50), (int)($_GET['offset'] ?? 0), $filters),
                'stats'      => getAuditStats(),
                'pagination' => ['limit' => (int)($_GET['limit'] ?? 50), 'offset' => (int)($_GET['offset'] ?? 0)],
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;

        case 'stats':
            echo json_encode(getAuditStats(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Acción no válida', 'available' => ['logs', 'stats']]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
}
