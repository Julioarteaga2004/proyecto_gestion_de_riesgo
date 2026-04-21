<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$db = Database::getInstance();

// Actualizar rutas que no comienzan con /
$sql = "UPDATE fotos_caso 
        SET ruta_archivo = CONCAT('/', ruta_archivo) 
        WHERE ruta_archivo NOT LIKE '/%' 
        AND ruta_archivo LIKE 'uploads%'";

$db->execute($sql);

echo "✓ Rutas actualizadas en la base de datos\n";
?>
