<?php
//session_start();

require_once dirname(__DIR__, 2) . '/classes/Database.php';

function obtenerEvidenciaReportePorId(int $id): ?array
{
    $conn = Database::getInstance()->getConnection();

    $sql = "SELECT 
                id,
                reporte_id,
                nombre_archivo,
                ruta_archivo,
                tipo_archivo,
                tipo_mime,
                tamano_bytes,
                subido_en
            FROM evidencias_reporte
            WHERE id = :id
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $fila = $stmt->fetch();

    return $fila ?: null;
}

// 1. Validar ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit('ID de evidencia no válido.');
}

// 2. Validar sesión
/*if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit('No autorizado.');
}*/

// 3. Buscar evidencia
$evidencia = obtenerEvidenciaReportePorId($id);

if (!$evidencia) {
    http_response_code(404);
    exit('Evidencia no encontrada.');
}

// 4. Construir ruta absoluta
$rutaRelativa = ltrim($evidencia['ruta_archivo'], '/\\');
$rutaAbsoluta = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . $rutaRelativa;

// DEBUG TEMPORAL
/*echo '<pre>';
echo 'Ruta guardada en BD: ' . $evidencia['ruta_archivo'] . "\n";
echo 'Ruta absoluta construida: ' . $rutaAbsoluta . "\n";
echo 'dirname(__DIR__, 2): ' . dirname(__DIR__, 2) . "\n";
exit;*/

// 5. Validar que exista el archivo
if (!is_file($rutaAbsoluta)) {
    http_response_code(404);
    
    exit('El archivo no existe en el servidor.');
}

// 6. Tipo MIME por defecto
$mime = $evidencia['tipo_mime'] ?: 'application/octet-stream';

// 7. Mostrar inline
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($rutaAbsoluta));
header('Content-Disposition: inline; filename="' . basename($evidencia['nombre_archivo']) . '"');

readfile($rutaAbsoluta);
exit;