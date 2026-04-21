<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/classes/Database.php';
$db = Database::getInstance();
$roles = $db->query('SELECT * FROM roles ORDER BY id');
var_export($roles);
