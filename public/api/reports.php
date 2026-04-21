<?php
ob_clean();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

class ReportsAPI
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ----------------------------------------------------------------
    // Listar reportes con filtros
    // ----------------------------------------------------------------
    public function getReports(array $filters = []): array
    {
        $orgId = isset($filters['org_id']) && is_numeric($filters['org_id']) ? (int) $filters['org_id'] : null;
        $estado = isset($filters['estado']) && trim($filters['estado']) !== '' ? trim($filters['estado']) : null;
        $prioridad = isset($filters['prioridad']) && trim($filters['prioridad']) !== '' ? trim($filters['prioridad']) : null;
        $search = isset($filters['busqueda']) && trim($filters['busqueda']) !== '' ? trim($filters['busqueda']) : null;
        $limit = max(1, min(200, (int) ($filters['limit'] ?? 50)));
        $offset = max(0, (int) ($filters['offset'] ?? 0));

        $sql = "SELECT r.id, r.descripcion, r.estado, r.prioridad, o.nombre AS nombre_organizacion, r.creado_en, r.validado_en
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE ( ? IS NULL OR r.organizacion_asignada_id = ? )
                  AND ( ? IS NULL OR r.estado COLLATE utf8mb4_general_ci = ? )
                  AND ( ? IS NULL OR r.prioridad COLLATE utf8mb4_general_ci = ? )";

        $types = 'iissss';
        $params = [
            $orgId, $orgId,
            $estado, $estado,
            $prioridad, $prioridad,
        ];

        if ($search) {
            $sql .= " AND (r.descripcion LIKE ? OR o.nombre LIKE ? OR r.id = ? )";
            $searchParam = '%' . $search . '%';
            $types .= 'ssi';
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = (int) $search;
        }

        $sql .= " ORDER BY r.creado_en DESC LIMIT ? OFFSET ?";
        $types .= 'ii';
        $params[] = $limit;
        $params[] = $offset;

        $rows = $this->db->query($sql, $types, $params);

        return ['success' => true, 'reports' => $rows];
    }

    // ----------------------------------------------------------------
    // Obtener detalle de un reporte
    // ----------------------------------------------------------------
    public function getReport(int $reportId): array
    {
        $report = $this->db->callProcFetchOne('sp_reportes_obtener', 'i', [$reportId]);

        if (!$report) {
            return ['success' => false, 'message' => 'Reporte no encontrado'];
        }

        // Obtener tipos de riesgo asociados
        $tiposRiesgo = $this->db->callProcFetchAll('sp_reportes_tipos_listar', 'i', [$reportId]);

        // Obtener evidencias
        $evidencias = $this->db->callProcFetchAll('sp_evidencias_reporte_listar', 'i', [$reportId]);

        // Obtener metadatos
        $metadatos = $this->db->callProcFetchOne('sp_metadatos_reporte_obtener', 'i', [$reportId]);

        return [
            'success' => true,
            'report' => $report,
            'tipos_riesgo' => $tiposRiesgo,
            'evidencias' => $evidencias,
            'metadatos' => $metadatos
        ];
    }

    // ----------------------------------------------------------------
    // Validar reporte
    // ----------------------------------------------------------------
    public function validateReport(array $data): array
    {
        $reportId = (int) ($data['report_id'] ?? 0);
        $valido = (int) ($data['valido'] ?? 1); // 1 = válido, 0 = inválido
        $notas = trim($data['notas'] ?? '');
        $userId = (int) ($data['user_id'] ?? 0); // ID del inspector

        if (!$reportId || !$userId) {
            return ['success' => false, 'message' => 'Datos incompletos'];
        }

        $estado = $valido ? 'valido' : 'invalido';

        $this->db->callProc('sp_reportes_validar', 'sssss', [
            $reportId, $estado, null, $notas, $userId
        ]);

        return ['success' => true, 'message' => 'Reporte ' . ($valido ? 'validado' : 'rechazado') . ' exitosamente'];
    }

    // ----------------------------------------------------------------
    // Cambiar prioridad
    // ----------------------------------------------------------------
    public function setPriority(array $data): array
    {
        $reportId = (int) ($data['report_id'] ?? 0);
        $prioridad = trim($data['prioridad'] ?? '');

        if (!$reportId || !in_array($prioridad, ['low', 'medium', 'high'])) {
            return ['success' => false, 'message' => 'Datos inválidos'];
        }

        $this->db->execute(
            'UPDATE reportes SET prioridad = ? WHERE id = ?',
            'si',
            [$prioridad, $reportId]
        );

        return ['success' => true, 'message' => 'Prioridad cambiada exitosamente'];
    }

    // ----------------------------------------------------------------
    // Obtener estadísticas
    // ----------------------------------------------------------------
    public function getStats(): array
    {
        $stats = $this->db->queryOne('
            SELECT
                COUNT(CASE WHEN estado = "pending_validation" THEN 1 END) as pendientes,
                COUNT(CASE WHEN estado = "valido" THEN 1 END) as validados,
                COUNT(CASE WHEN validado_en >= CURDATE() THEN 1 END) as validados_hoy,
                COUNT(CASE WHEN prioridad = "high" THEN 1 END) as prioridad_alta,
                ROUND(AVG(TIMESTAMPDIFF(HOUR, creado_en, validado_en)), 1) as tiempo_promedio_horas
            FROM reportes
        ');

        return ['success' => true, 'stats' => $stats];
    }

    // ----------------------------------------------------------------
    // Tendencias por mes (últimos 12 meses)
    // ----------------------------------------------------------------
    public function getTrends(): array
    {
        $data = $this->db->query('
            SELECT 
                DATE_FORMAT(creado_en, "%Y-%m") as mes,
                COUNT(*) as total,
                COUNT(CASE WHEN estado = "valido" THEN 1 END) as validados,
                COUNT(CASE WHEN prioridad = "high" THEN 1 END) as alta_prioridad
            FROM reportes
            WHERE creado_en >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(creado_en, "%Y-%m")
            ORDER BY mes ASC
        ');

        return ['success' => true, 'trends' => $data];
    }

    // ----------------------------------------------------------------
    // Reportes agrupados por estado
    // ----------------------------------------------------------------
    public function getReportsByStatus(): array
    {
        $data = $this->db->query('
            SELECT 
                estado,
                COUNT(*) as total
            FROM reportes
            GROUP BY estado
        ');

        return ['success' => true, 'by_status' => $data];
    }

    // ----------------------------------------------------------------
    // Reportes agrupados por tipo de riesgo
    // ----------------------------------------------------------------
    public function getReportsByRiskType(): array
    {
        $data = $this->db->query('
            SELECT 
                tr.nombre as tipo_riesgo,
                COUNT(DISTINCT r.id) as total
            FROM reportes r
            LEFT JOIN reportes_tipos_riesgo rtr ON rtr.reporte_id = r.id
            LEFT JOIN tipos_riesgo tr ON tr.id = rtr.tipo_riesgo_id
            WHERE tr.id IS NOT NULL
            GROUP BY tr.id, tr.nombre
            ORDER BY total DESC
            LIMIT 10
        ');

        return ['success' => true, 'by_risk_type' => $data];
    }

    // ----------------------------------------------------------------
    // Reportes agrupados por prioridad
    // ----------------------------------------------------------------
    public function getReportsByPriority(): array
    {
        $data = $this->db->query('
            SELECT 
                prioridad,
                COUNT(*) as total
            FROM reportes
            GROUP BY prioridad
            ORDER BY 
                CASE prioridad 
                    WHEN "high" THEN 1
                    WHEN "medium" THEN 2
                    WHEN "low" THEN 3
                    ELSE 4
                END
        ');

        return ['success' => true, 'by_priority' => $data];
    }

    // ----------------------------------------------------------------
    // Listado de reportes validados (solo lectura)
    // ----------------------------------------------------------------
    public function getValidatedReports(array $filters = []): array
    {
        $dateFrom = isset($filters['date_from']) && trim($filters['date_from']) !== '' ? trim($filters['date_from']) : null;
        $dateTo = isset($filters['date_to']) && trim($filters['date_to']) !== '' ? trim($filters['date_to']) : null;
        $riskTypeId = isset($filters['risk_type_id']) && is_numeric($filters['risk_type_id']) ? (int) $filters['risk_type_id'] : null;
        $limit = max(1, min(500, (int) ($filters['limit'] ?? 100)));
        $offset = max(0, (int) ($filters['offset'] ?? 0));

        $sql = "SELECT 
                    r.id, r.descripcion, r.estado, r.prioridad,
                    o.nombre as organizacion, 
                    r.creado_en, 
                    r.validado_en,
                    COALESCE((SELECT GROUP_CONCAT(tr.nombre SEPARATOR ', ') 
                        FROM reportes_tipos_riesgo rtr2 
                        JOIN tipos_riesgo tr ON tr.id = rtr2.tipo_riesgo_id 
                        WHERE rtr2.reporte_id = r.id
                    ), '') as tipos_riesgo,
                    COALESCE((SELECT COUNT(*) FROM evidencias_reporte e WHERE e.reporte_id = r.id), 0) as evidencia_count
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE r.estado = 'valido'";
        
        $types = '';
        $params = [];

        if ($dateFrom) {
            $sql .= " AND DATE(r.validado_en) >= ?";
            $params[] = $dateFrom;
            $types .= 's';
        }

        if ($dateTo) {
            $sql .= " AND DATE(r.validado_en) <= ?";
            $params[] = $dateTo;
            $types .= 's';
        }

        if ($riskTypeId) {
            $sql .= " AND EXISTS(
                SELECT 1 FROM reportes_tipos_riesgo rtr3 
                WHERE rtr3.reporte_id = r.id AND rtr3.tipo_riesgo_id = ?
            )";
            $params[] = $riskTypeId;
            $types .= 'i';
        }

        $sql .= " ORDER BY r.validado_en DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        $rows = $this->db->query($sql, $types, $params);

        return ['success' => true, 'reports' => $rows];
    }

    // ----------------------------------------------------------------
    // Exportar datos en JSON
    // ----------------------------------------------------------------
    public function exportJSON(array $filters = []): array
    {
        $dateFrom = isset($filters['date_from']) && trim($filters['date_from']) !== '' ? trim($filters['date_from']) : null;
        $dateTo = isset($filters['date_to']) && trim($filters['date_to']) !== '' ? trim($filters['date_to']) : null;

        $sql = "SELECT 
                    r.id, r.descripcion, r.estado, r.prioridad, 
                    o.nombre as organizacion, r.creado_en, r.validado_en,
                    COALESCE((SELECT GROUP_CONCAT(tr.nombre SEPARATOR ', ') 
                        FROM reportes_tipos_riesgo rtr2 
                        JOIN tipos_riesgo tr ON tr.id = rtr2.tipo_riesgo_id 
                        WHERE rtr2.reporte_id = r.id
                    ), '') as tipos_riesgo,
                    COALESCE((SELECT COUNT(*) FROM evidencias_reporte e WHERE e.reporte_id = r.id), 0) as evidencia_count
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE 1=1";
        
        $types = '';
        $params = [];

        if ($dateFrom) {
            $sql .= " AND DATE(r.creado_en) >= ?";
            $params[] = $dateFrom;
            $types .= 's';
        }

        if ($dateTo) {
            $sql .= " AND DATE(r.creado_en) <= ?";
            $params[] = $dateTo;
            $types .= 's';
        }

        $sql .= " ORDER BY r.creado_en DESC";

        $data = $types ? $this->db->query($sql, $types, $params) : $this->db->query($sql);

        return ['success' => true, 'data' => $data];
    }

}


try {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['success' => false, 'message' => 'JSON inválido', 'error' => json_last_error_msg()]);
        exit;
    }

    $api = new ReportsAPI();
    $action = $input['action'] ?? '';

    switch ($action) {
        case 'get_reports':
            echo json_encode($api->getReports($input));
            break;
        case 'get_report':
            echo json_encode($api->getReport((int) ($input['report_id'] ?? 0)));
            break;
        case 'validate_report':
            echo json_encode($api->validateReport($input));
            break;
        case 'set_priority':
            echo json_encode($api->setPriority($input));
            break;
        case 'get_stats':
            echo json_encode($api->getStats());
            break;
        case 'get_trends':
            echo json_encode($api->getTrends());
            break;
        case 'get_reports_by_status':
            echo json_encode($api->getReportsByStatus());
            break;
        case 'get_reports_by_risk_type':
            echo json_encode($api->getReportsByRiskType());
            break;
        case 'get_reports_by_priority':
            echo json_encode($api->getReportsByPriority());
            break;
        case 'get_validated_reports':
            echo json_encode($api->getValidatedReports($input));
            break;
        case 'export_json':
            echo json_encode($api->exportJSON($input));
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida: ' . $action]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error en el servidor',
        'error' => env('APP_DEBUG', 'false') === 'true' ? $e->getMessage() : 'Error interno'
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fatal en el servidor',
        'error' => env('APP_DEBUG', 'false') === 'true' ? $e->getMessage() : 'Error interno'
    ]);
}