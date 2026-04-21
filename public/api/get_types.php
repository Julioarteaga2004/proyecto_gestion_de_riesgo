<?php
header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CONTROLLERS_DIR . '/ReportController.php';

$controller = new ReportController();
$controller->getTypes();
