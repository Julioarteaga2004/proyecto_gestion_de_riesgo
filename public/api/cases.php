<?php
define('FPDF_FONTPATH', dirname(__DIR__, 2) . '/vendor/fpdf/font/');
if (ob_get_level() > 0) {
    ob_clean();
}
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';
require_once dirname(__DIR__, 2) . '/vendor/fpdf.php';

class CasesAPI
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function handleRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $_GET['action'] ?? '';

        switch ($method) {
            case 'GET':
                if ($path === 'list') {
                    $this->getCases();
                } elseif ($path === 'detail') {
                    $this->getCaseDetail();
                } elseif ($path === 'reports') {
                    $this->getValidatedReports();
                } elseif ($path === 'stats') {
                    $this->getStats();
                } elseif ($path === 'report_detail') {
                    $this->getReportDetail();
                } elseif ($path === 'notes') {
                    $this->getCaseNotes();
                } elseif ($path === 'history') {
                    $this->getCaseHistory();
                } elseif ($path === 'generate_pdf') {
                    $this->generatePDF();
                }
                break;
            case 'POST':
                if ($path === 'create') {
                    $this->createCase();
                } elseif ($path === 'add_note') {
                    $this->addNote();
                } elseif ($path === 'resolve') {
                    $this->resolveCase();
                } elseif ($path === 'upload_evidence') {
                    $this->uploadEvidence();
                } elseif ($path === 'upload_validation_evidence') {
                    $this->uploadValidationEvidence();
                } elseif ($path === 'upload_case_photos') {
                    $this->uploadCasePhotos();
                } elseif ($path === 'validate_report') {
                    $this->validateReport();
                } elseif ($path === 'reject_report') {
                    $this->rejectReport();
                } elseif ($path === 'generate_pdf') {
                    $this->generatePDF();
                }
                break;
            case 'PUT':
                if ($path === 'update') {
                    $this->updateCase();
                }
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
        }
    }

    private function getValidatedReports()
    {
        // Solo reportes validados por inspector
        $sql = "SELECT r.id, r.descripcion, r.estado, r.prioridad, o.nombre AS organizacion, r.creado_en
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE r.estado = 'valido'";
        $reports = $this->db->query($sql);
        echo json_encode($reports);
    }

    private function getStats()
    {
        $sql = "SELECT 
                    COUNT(CASE WHEN estado = 'pending_validation' THEN 1 END) AS pendientes,
                    COUNT(CASE WHEN estado = 'valido' THEN 1 END) AS validados,
                    COUNT(CASE WHEN estado = 'rechazado' THEN 1 END) AS rechazados,
                    COUNT(*) AS total
                FROM reportes";
        $stats = $this->db->queryOne($sql);
        echo json_encode($stats);
    }

    private function getReportDetail()
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            return;
        }

        $sql = "SELECT r.id, r.descripcion, r.estado, r.prioridad, r.organizacion_asignada_id, o.nombre AS organizacion,
                       r.creado_en, r.validado_por, r.validado_en, r.notas_validacion
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE r.id = ?";
        $report = $this->db->queryOne($sql, 'i', [$id]);
        echo json_encode($report);
    }

    private function getCases()
    {
        $estado = $_GET['estado'] ?? 'pending_validation';
        $sql = "SELECT r.id, r.descripcion, r.estado, r.prioridad, o.nombre AS organizacion, r.creado_en
                FROM reportes r
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id
                WHERE r.estado = ?
                ORDER BY r.creado_en DESC";
        $reports = $this->db->query($sql, 's', [$estado]);
        echo json_encode($reports);
    }

    private function getCaseDetail()
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            return;
        }

        // Caso
        $sql = "SELECT c.*, o.nombre AS organizacion FROM casos c LEFT JOIN organizaciones o ON o.id = c.organizacion_id WHERE c.id = $id";
        $result = $this->db->query($sql);
        $case = $result ? $result[0] ?? null : null;

        if (!$case) {
            http_response_code(404);
            echo json_encode(['error' => 'Case not found']);
            return;
        }

        // Reportes relacionados
        $sql = "SELECT r.id, r.descripcion, r.estado, r.prioridad, r.creado_en FROM reportes r
                INNER JOIN casos_reportes cr ON cr.reporte_id = r.id WHERE cr.caso_id = $id";
        $reports = $this->db->query($sql) ?? [];

        // Notas
        $sql = "SELECT n.nota, n.creado_en, u.nombre AS usuario FROM notas_caso n
                LEFT JOIN usuarios u ON u.id = n.usuario_id WHERE n.caso_id = $id ORDER BY n.creado_en DESC";
        $notes = $this->db->query($sql) ?? [];

        // Resoluciones
        $sql = "SELECT res.descripcion, res.tipo_intervencion, res.resuelto_en, u.nombre AS resuelto_por FROM resoluciones_caso res
                LEFT JOIN usuarios u ON u.id = res.resuelto_por WHERE res.caso_id = $id ORDER BY res.resuelto_en DESC";
        $resolutions = $this->db->query($sql) ?? [];

        echo json_encode([
            'case' => $case,
            'reports' => $reports,
            'notes' => $notes,
            'resolutions' => $resolutions
        ]);
    }

    private function createCase()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
            return;
        }

        $titulo = $data['titulo'] ?? '';
        $descripcion = $data['descripcion'] ?? '';
        $prioridad = $data['prioridad'] ?? 'normal';
        $organizacion_id = $data['organizacion_id'] ?? 0;
        $reportes = $data['reportes'] ?? [];

        if (!$titulo || !$organizacion_id) {
            http_response_code(400);
            echo json_encode(['error' => 'Title and organization required']);
            return;
        }

        // Insertar caso
        $userId = 1; // TODO: Obtener del usuario logueado
        $sql = "INSERT INTO casos (organizacion_id, titulo, descripcion, prioridad, creado_por, creado_en, estado) VALUES (?, ?, ?, ?, ?, NOW(), 'abierto')";
        $this->db->execute($sql, 'isssi', [$organizacion_id, $titulo, $descripcion, $prioridad, $userId]);
        $caseId = $this->db->lastInsertId();

        // Relacionar reportes
        foreach ($reportes as $reporteId) {
            $reporteId = (int) $reporteId;
            $sql = "INSERT INTO casos_reportes (caso_id, reporte_id, agregado_por, agregado_en) VALUES (?, ?, ?, NOW())";
            $this->db->execute($sql, 'iii', [$caseId, $reporteId, $userId]);
        }

        echo json_encode(['success' => true, 'id' => $caseId]);
    }

    private function updateCase()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int) ($data['id'] ?? 0);
        if (!$id || !$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
            return;
        }

        $titulo = $data['titulo'] ?? '';
        $descripcion = $data['descripcion'] ?? '';
        $prioridad = $data['prioridad'] ?? 'normal';

        $sql = "UPDATE casos SET titulo = ?, descripcion = ?, prioridad = ? WHERE id = ?";
        $this->db->execute($sql, 'sssi', [$titulo, $descripcion, $prioridad, $id]);

        echo json_encode(['success' => true]);
    }

    private function addNote()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $caseId = (int) ($data['case_id'] ?? 0);
        $nota = $data['nota'] ?? '';

        if (!$caseId || !$nota) {
            http_response_code(400);
            echo json_encode(['error' => 'Case ID and note required']);
            return;
        }

        $userId = 1; // TODO: Obtener del usuario logueado
        $sql = "INSERT INTO notas_caso (caso_id, usuario_id, nota, creado_en) VALUES (?, ?, ?, NOW())";
        $this->db->execute($sql, 'iis', [$caseId, $userId, $nota]);
        echo json_encode(['success' => true]);
    }

    private function resolveCase()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $caseId = (int) ($data['case_id'] ?? 0);
        $descripcion = $data['descripcion'] ?? '';
        $tipo_intervencion = $data['tipo_intervencion'] ?? '';

        if (!$caseId || !$descripcion) {
            http_response_code(400);
            echo json_encode(['error' => 'Case ID and description required']);
            return;
        }

        $userId = 1; // TODO: Obtener del usuario logueado

        // Insertar resolución
        $sql = "INSERT INTO resoluciones_caso (caso_id, resuelto_por, descripcion, tipo_intervencion, resuelto_en) VALUES (?, ?, ?, ?, NOW())";
        $this->db->execute($sql, 'iiss', [$caseId, $userId, $descripcion, $tipo_intervencion]);
        $resolucionId = $this->db->lastInsertId();

        // Cerrar caso
        $sql = "UPDATE casos SET estado = 'resuelto', cerrado_en = NOW(), cerrado_por = ? WHERE id = ?";
        $this->db->execute($sql, 'ii', [$userId, $caseId]);

        echo json_encode(['success' => true, 'resolucion_id' => $resolucionId]);
    }

    private function uploadEvidence()
    {
        $resolucionId = (int) ($_POST['resolucion_id'] ?? 0);
        if (!$resolucionId) {
            http_response_code(400);
            echo json_encode(['error' => 'Resolucion ID required']);
            return;
        }

        $uploadDir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadedFiles = [];
        if (!empty($_FILES['evidencia'])) {
            $files = is_array($_FILES['evidencia']['name']) ? $_FILES['evidencia'] : [$_FILES['evidencia']];

            for ($i = 0; $i < count($files['name'] ?? []); $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $fileName = basename($files['name'][$i]);
                    $filePath = $uploadDir . uniqid() . '_' . $fileName;

                    if (move_uploaded_file($files['tmp_name'][$i], $filePath)) {
                        // Insertar en base de datos
                        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
                        $size = filesize($filePath);
                        $sql = "INSERT INTO evidencias_resolucion (resolucion_id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes) VALUES (?, ?, ?, 'documento', ?, ?)";
                        $this->db->execute($sql, 'isssi', [$resolucionId, $fileName, $filePath, $mime, $size]);
                        $uploadedFiles[] = $fileName;
                    }
                }
            }
        }

        echo json_encode(['success' => true, 'uploaded' => $uploadedFiles]);
    }

    private function uploadValidationEvidence()
    {
        $reporteId = (int) ($_POST['reporte_id'] ?? 0);
        if (!$reporteId) {
            http_response_code(400);
            echo json_encode(['error' => 'Reporte ID required']);
            return;
        }

        $uploadDir = dirname(__DIR__) . '/uploads/validation/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadedFiles = [];
        if (!empty($_FILES['evidencia'])) {
            $files = is_array($_FILES['evidencia']['name']) ? $_FILES['evidencia'] : [$_FILES['evidencia']];

            for ($i = 0; $i < count($files['name'] ?? []); $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $fileName = basename($files['name'][$i]);
                    $filePath = $uploadDir . uniqid() . '_' . $fileName;

                    if (move_uploaded_file($files['tmp_name'][$i], $filePath)) {
                        // Insertar en base de datos - asumiendo tabla evidencias_validacion
                        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
                        $size = filesize($filePath);
                        $sql = "INSERT INTO evidencias_validacion (reporte_id, nombre_archivo, ruta_archivo, tipo_mime, tamano_bytes, subido_en) VALUES (?, ?, ?, ?, ?, NOW())";
                        $this->db->execute($sql, 'isssi', [$reporteId, $fileName, $filePath, $mime, $size]);
                        $uploadedFiles[] = $fileName;
                    }
                }
            }
        }

        echo json_encode(['success' => true, 'uploaded' => $uploadedFiles]);
    }

    private function uploadCasePhotos()
    {
        $caseId = (int) ($_POST['case_id'] ?? 0);
        if (!$caseId) {
            http_response_code(400);
            echo json_encode(['error' => 'Case ID required']);
            return;
        }

        $uploadDir = dirname(__DIR__) . '/uploads/case_photos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadedFiles = [];
        if (!empty($_FILES['fotos'])) {
            $files = is_array($_FILES['fotos']['name']) ? $_FILES['fotos'] : [$_FILES['fotos']];

            for ($i = 0; $i < count($files['name'] ?? []); $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $fileName = basename($files['name'][$i]);
                    $uniqueName = uniqid() . '_' . $fileName;
                    $filePath = $uploadDir . $uniqueName;
                    $relativeUri = '/uploads/case_photos/' . $uniqueName;

                    if (move_uploaded_file($files['tmp_name'][$i], $filePath)) {
                        // Insertar en base de datos - tabla fotos_caso
                        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
                        $size = filesize($filePath);
                        $sql = "INSERT INTO fotos_caso (caso_id, nombre_archivo, ruta_archivo, tipo_mime, tamano_bytes, subido_en) VALUES (?, ?, ?, ?, ?, NOW())";
                        $this->db->execute($sql, 'isssi', [$caseId, $fileName, $relativeUri, $mime, $size]);
                        $uploadedFiles[] = $fileName;
                    }
                }
            }
        }

        echo json_encode(['success' => true, 'uploaded' => $uploadedFiles]);
    }

    private function validateReport()
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            return;
        }

        $sql = "UPDATE reportes SET estado = 'valido' WHERE id = ?";
        $this->db->execute($sql, 'i', [$id]);

        echo json_encode(['success' => true]);
    }

    private function rejectReport()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $reason = trim($data['reason'] ?? '');
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            return;
        }

        // Store rejection reason in notas_validacion and change state to rejected
        $note = "[RECHAZADO] " . $reason;
        $sql = "UPDATE reportes SET estado = 'rechazado', notas_validacion = ? WHERE id = ?";
        $this->db->execute($sql, 'si', [$note, $id]);

        echo json_encode(['success' => true]);
    }

    private function generatePDF()
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            return;
        }

        // Obtener datos del reporte
        $sql = "SELECT r.*, o.nombre AS organizacion, u.nombre_completo AS validado_por_nombre FROM reportes r 
                LEFT JOIN organizaciones o ON o.id = r.organizacion_asignada_id 
                LEFT JOIN usuarios u ON u.id = r.validado_por 
                WHERE r.id = ?";
        $report = $this->db->queryOne($sql, 'i', [$id]);

        if (!$report) {
            http_response_code(404);
            echo json_encode(['error' => 'Report not found']);
            return;
        }

        // Obtener fotos del caso
        $sql = "SELECT fc.* FROM fotos_caso fc
                INNER JOIN casos_reportes cr ON cr.caso_id = fc.caso_id
                WHERE cr.reporte_id = ?
                ORDER BY fc.subido_en";
        $fotos = $this->db->query($sql, 'i', [$id]) ?? [];

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $pdf = $this->createSimplePDF($report, $fotos);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="reporte_validacion_' . $id . '.pdf"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . strlen($pdf));

        echo $pdf;
        flush();
        exit;
    }

    private function createSimplePDF($report, $fotos)
    {
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Helvetica', '', 16);
        $pdf->Cell(0, 10, 'REPORTE DE VALIDACION - SRARO #' . $report['id'], 0, 1);

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(0, 7, 'EMPRESA: ' . ($report['organizacion'] ?: 'No especificada'), 0, 1);
        $pdf->Cell(0, 7, 'ID DEL REPORTE: #' . $report['id'], 0, 1);
        $pdf->Cell(0, 7, 'CREADO: ' . date('d/m/Y', strtotime($report['creado_en'])), 0, 1);
        $pdf->Cell(0, 7, 'VALIDADO: ' . ($report['validado_en'] ? date('d/m/Y', strtotime($report['validado_en'])) : 'N/A'), 0, 1);
        $pdf->Cell(0, 7, 'VALIDADO POR: ' . ($report['validado_por_nombre'] ?: 'N/A'), 0, 1);
        $pdf->Ln(4);

        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->Cell(0, 7, 'DESCRIPCION:', 0, 1);
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->MultiCell(0, 6, $report['descripcion'] ?: '-');
        $pdf->Ln(4);

        if (!empty($fotos)) {
            $pdf->SetFont('Helvetica', 'B', 12);
            $pdf->Cell(0, 7, 'FOTOS ADJUNTAS:', 0, 1);
            $pdf->Ln(2);
            $pdf->SetFont('Helvetica', '', 10);

            $maxWidth = 60;
            $maxHeight = 50;
            $x = 15;
            $y = $pdf->GetY();
            $col = 0;

            foreach ($fotos as $foto) {
                $photoPath = $this->getAbsolutePhotoPath($foto['ruta_archivo']);
                if (!file_exists($photoPath)) {
                    continue;
                }

                $info = getimagesize($photoPath);
                if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/jpg', 'image/png'], true)) {
                    continue;
                }

                $ratio = min($maxWidth / $info[0], $maxHeight / $info[1]);
                $width = $info[0] * $ratio;
                $height = $info[1] * $ratio;

                if ($x + $width > 200) {
                    $x = 15;
                    $y += $maxHeight + 25;
                }

                $pdf->Image($photoPath, $x, $y, $width, $height);
                $x += $width + 10;
                $col++;
            }
        }

        return $pdf->Output('S');
    }

    private function createPdfImageObjects(array $fotos)
    {
        $images = [];
        $index = 1;

        foreach ($fotos as $foto) {
            $path = $this->getAbsolutePhotoPath($foto['ruta_archivo']);
            if (!file_exists($path) || filesize($path) === 0) {
                continue;
            }

            $info = getimagesize($path);
            if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/jpg'], true)) {
                continue;
            }

            $data = file_get_contents($path);
            if ($data === false) {
                continue;
            }

            $images[] = [
                'name' => 'Im' . $index,
                'filename' => $foto['nombre_archivo'],
                'uploaded' => date('d/m/Y H:i', strtotime($foto['subido_en'])),
                'width' => $info[0],
                'height' => $info[1],
                'data' => $data,
            ];
            $index++;
        }

        return $images;
    }

    private function getAbsolutePhotoPath(string $rutaArchivo)
    {
        $rutaArchivo = str_replace('\\', '/', $rutaArchivo);
        if (preg_match('#^[A-Za-z]:/#', $rutaArchivo) || strpos($rutaArchivo, '/') === 0) {
            return str_replace('/', DIRECTORY_SEPARATOR, $rutaArchivo);
        }

        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rutaArchivo);
    }

    private function escapePdfText(string $text): string
    {
        // Convertir texto UTF-8 a ISO-8859-1 para que el PDF generado manualmente sea válido.
        // Usa transliteración para acentos y caracteres comunes.
        $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
        if ($converted === false) {
            $converted = utf8_decode($text);
        }

        // Eliminar caracteres no imprimibles y conservar solo bytes válidos.
        $converted = preg_replace('/[\x00-\x1F\x7F]/', ' ', $converted);
        $converted = str_replace('\\', '\\\\', $converted);
        $converted = str_replace('(', '\\(', $converted);
        $converted = str_replace(')', '\\)', $converted);
        $converted = str_replace(["\r", "\n"], ' ', $converted);

        return substr($converted, 0, 200);
    }

    private function getCaseNotes()
    {
        $caseId = (int) ($_GET['case_id'] ?? 0);
        $sql = "SELECT n.nota, n.creado_en, u.nombre AS usuario FROM notas_caso n
                LEFT JOIN usuarios u ON u.id = n.usuario_id WHERE n.caso_id = ? ORDER BY n.creado_en DESC";
        $notes = $this->db->query($sql, 'i', [$caseId]) ?? [];
        echo json_encode($notes);
    }

    private function getCaseHistory()
    {
        $caseId = (int) ($_GET['case_id'] ?? 0);
        // Combinar notas y resoluciones como historial
        $sql = "SELECT 'nota' AS tipo, n.nota AS contenido, n.creado_en, u.nombre AS usuario FROM notas_caso n
                LEFT JOIN usuarios u ON u.id = n.usuario_id WHERE n.caso_id = ?
                UNION ALL
                SELECT 'resolucion' AS tipo, res.descripcion AS contenido, res.resuelto_en AS creado_en, u.nombre AS usuario FROM resoluciones_caso res
                LEFT JOIN usuarios u ON u.id = res.resuelto_por WHERE res.caso_id = ?
                ORDER BY creado_en DESC";
        $history = $this->db->query($sql, 'ii', [$caseId, $caseId]) ?? [];
        echo json_encode($history);
    }
}

$api = new CasesAPI();
$api->handleRequest();
?>