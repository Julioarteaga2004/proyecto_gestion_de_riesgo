<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$id = $_GET['id'] ?? 0;
if (!$id) die('ID required');

$db = Database::getInstance();

// 1. Obtener reporte
echo "=== REPORTE ===\n";
$report = $db->queryOne("SELECT id, descripcion, organizacion_asignada_id FROM reportes WHERE id = ?", 'i', [$id]);
echo "Reporte encontrado: " . ($report ? "SÍ" : "NO") . "\n";
if ($report) {
    echo "ID: " . $report['id'] . "\n";
    echo "Descripción: " . substr($report['descripcion'], 0, 50) . "...\n";
}

// 2. Obtener casos relacionados
echo "\n=== CASOS RELACIONADOS ===\n";
$casos = $db->query("SELECT cr.*, c.titulo FROM casos_reportes cr 
                     INNER JOIN casos c ON c.id = cr.caso_id 
                     WHERE cr.reporte_id = ?", 'i', [$id]);
echo "Casos encontrados: " . count($casos) . "\n";
if (!empty($casos)) {
    foreach ($casos as $caso) {
        echo "- Caso ID: " . $caso['caso_id'] . ", Título: " . $caso['titulo'] . "\n";
    }
}

// 3. Obtener fotos del caso
echo "\n=== FOTOS DEL CASO ===\n";
$fotos = $db->query("SELECT fc.* FROM fotos_caso fc
                    INNER JOIN casos_reportes cr ON cr.caso_id = fc.caso_id
                    WHERE cr.reporte_id = ?
                    ORDER BY fc.subido_en", 'i', [$id]);
echo "Fotos encontradas: " . count($fotos) . "\n";
if (!empty($fotos)) {
    foreach ($fotos as $foto) {
        echo "- " . $foto['nombre_archivo'] . "\n";
        echo "  Ruta: " . $foto['ruta_archivo'] . "\n";
        $rutaAbsoluta = dirname(__DIR__) . $foto['ruta_archivo'];
        echo "  Path absoluto: " . $rutaAbsoluta . "\n";
        echo "  Existe: " . (file_exists($rutaAbsoluta) ? "SÍ" : "NO") . "\n";
        if (file_exists($rutaAbsoluta)) {
            echo "  Tamaño: " . filesize($rutaAbsoluta) . " bytes\n";
        }
        echo "\n";
    }
} else {
    echo "⚠️ Sin fotos para este reporte\n";
}

// 4. Resumen
echo "\n=== RESUMEN ===\n";
if ($report && !empty($casos) && !empty($fotos)) {
    echo "✓ Todo parece estar conectado correctamente\n";
    echo "✓ Debería poder generar PDF con fotos\n";
} else {
    echo "✗ Falta algo:\n";
    if (!$report) echo "  - No se encontró el reporte\n";
    if (empty($casos)) echo "  - No hay casos relacionados (¿subió fotos?)\n";
    if (empty($fotos)) echo "  - No hay fotos guardadas en base de datos\n";
}
?>
