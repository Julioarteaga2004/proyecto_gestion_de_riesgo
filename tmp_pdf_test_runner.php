<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$_SERVER["REQUEST_METHOD"] = "GET";
$_SERVER["HTTP_HOST"] = "localhost";
$_GET["action"] = "generate_pdf";
$_GET["id"] = 39;
ob_start();
include 'public/api/cases.php';
$out = ob_get_clean();
file_put_contents('tmp_pdf_test_output.bin', $out);
echo 'Wrote ' . strlen($out) . " bytes\n";
