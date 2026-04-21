<?php
header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

try {
    $db = Database::getInstance();
    //Totales
    $totales = $db->queryOne("
        SELECT
            COUNT(*) AS total,
            SUM(validado_por IS NOT NULL) AS validated,
            SUM(estado = 'en_analisis') AS analyzing,
            SUM(prioridad IN ('alto','critico')) AS priority
        FROM reportes
    ");

    // ── Distribución por estado
    $statusData = $db->query(
        "SELECT estado, COUNT(*) AS count FROM reportes GROUP BY estado"
    );

    // Distribución por tipo de riesgo 
    $riskData = $db->query("
        SELECT tr.nombre, COUNT(DISTINCT rtr.reporte_id) AS count
        FROM tipos_riesgo tr
        LEFT JOIN reportes_tipos_riesgo rtr ON tr.id = rtr.tipo_riesgo_id
        GROUP BY tr.id, tr.nombre
        ORDER BY tr.nombre
    ");

    //Últimos 5 reportes 
    $recent = $db->query("
        SELECT r.id,
               GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipo_riesgo,
               r.estado,
               DATE_FORMAT(r.creado_en, '%d/%m/%Y') AS fecha
        FROM reportes r
        LEFT JOIN reportes_tipos_riesgo rtr ON rtr.reporte_id = r.id
        LEFT JOIN tipos_riesgo tr           ON tr.id = rtr.tipo_riesgo_id
        GROUP BY r.id, r.estado, r.creado_en
        ORDER BY r.creado_en DESC
        LIMIT 5
    ");

    echo json_encode([
        'success'       => true,
        'stats'         => [
            'total'     => (int) ($totales['total']     ?? 0),
            'validated' => (int) ($totales['validated'] ?? 0),
            'analyzing' => (int) ($totales['analyzing'] ?? 0),
            'priority'  => (int) ($totales['priority']  ?? 0),
        ],
        'statusData'    => $statusData,
        'riskTypeData'  => $riskData,
        'recentReports' => $recent,
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error al obtener estadísticas.']);
}
