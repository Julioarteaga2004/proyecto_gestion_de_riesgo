<?php
require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$db = Database::getInstance();

// Revisar reporte 39
$report39 = $db->queryOne("SELECT id, descripcion, estado FROM reportes WHERE id = 39");
echo "Report 39: " . json_encode($report39) . "\n";

// Revisar reporte 30
$report30 = $db->queryOne("SELECT id, descripcion, estado FROM reportes WHERE id = 30");
echo "Report 30: " . json_encode($report30) . "\n";

// Listar algunos reportes
$reports = $db->query("SELECT id, descripcion, estado FROM reportes LIMIT 5");
echo "First 5 reports: " . json_encode($reports) . "\n";
?>