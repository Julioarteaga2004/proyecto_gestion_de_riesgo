<?php
// Test the API endpoints directly
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../classes/Database.php';

$_POST = json_decode(file_get_contents('php://input'), true) ?? $_POST;

class TestAPI {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getTrends(): array {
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

    public function getReportsByStatus(): array {
        $data = $this->db->query('
            SELECT 
                estado,
                COUNT(*) as total
            FROM reportes
            GROUP BY estado
        ');
        return ['success' => true, 'by_status' => $data];
    }

    public function getReportsByRiskType(): array {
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

    public function getReportsByPriority(): array {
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
}

$action = $_POST['action'] ?? $_GET['action'] ?? null;

if (!$action) {
    echo json_encode(['success' => false, 'message' => 'No action specified']);
    exit;
}

$api = new TestAPI();

switch($action) {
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
    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
?>