<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'bootstrap.php';
require CLASSES_DIR . '/Database.php';
$db = Database::getInstance();
$tables = $db->query("SHOW TABLES LIKE 'tipos_riesgo'");
var_export($tables);
echo "\n";
$rows = $db->query('SELECT COUNT(*) AS cnt FROM tipos_riesgo');
var_export($rows);
echo "\n";
