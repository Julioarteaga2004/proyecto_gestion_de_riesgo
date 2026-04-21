<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$id = $_GET['id'] ?? 0;
if (!$id) die('ID required');

$db = Database::getInstance();
$report = $db->queryOne("SELECT id, descripcion FROM reportes WHERE id = ?", 'i', [$id]);
if (!$report) die('Reporte no encontrado');

$title = 'TEST PDF - SRARO #' . $id;
$description = $report['descripcion'];
$pdf = generateSimplePdf($title, $description);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="test_' . $id . '.pdf"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . strlen($pdf));

echo $pdf;
flush();
exit;

function generateSimplePdf($title, $description)
{
    $content = "BT\n";
    $content .= "/F1 16 Tf\n";
    $content .= "50 750 Td\n";
    $content .= "(" . escapePdfText($title) . ") Tj\n";
    $content .= "0 -30 Td\n";
    $content .= "/F1 12 Tf\n";
    $content .= "(DESCRIPCION:) Tj\n";
    $content .= "0 -15 Td\n";
    $content .= "/F1 10 Tf\n";

    $lines = explode("\n", wordwrap($description, 80, "\n"));
    foreach ($lines as $line) {
        $content .= "(" . escapePdfText($line) . ") Tj\n";
        $content .= "0 -12 Td\n";
    }

    $content .= "ET\n";

    $objects = [];
    $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
    $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
    $objects[3] = "<< /Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 612 792] /Contents 5 0 R >>";
    $objects[4] = "<< /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> >> >>";
    $objects[5] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "endstream";

    $pdf = "%PDF-1.4\n";
    $offsets = [];
    foreach ($objects as $num => $obj) {
        $offsets[$num] = strlen($pdf);
        $pdf .= $num . " 0 obj\n";
        $pdf .= $obj . "\n";
        $pdf .= "endobj\n";
    }

    $xref_start = strlen($pdf);
    $pdf .= "xref\n";
    $pdf .= "0 " . (count($objects) + 1) . "\n";
    $pdf .= sprintf("%010d 65535 f \n", 0);
    foreach ($offsets as $off) {
        $pdf .= sprintf("%010d 00000 n \n", $off);
    }

    $pdf .= "trailer\n";
    $pdf .= "<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n";
    $pdf .= $xref_start . "\n";
    $pdf .= "%%EOF\n";

    return $pdf;
}

function escapePdfText($text)
{
    $text = str_replace('\\', '\\\\', $text);
    $text = str_replace('(', '\\(', $text);
    $text = str_replace(')', '\\)', $text);
    $text = str_replace("\n", ' ', $text);
    $text = str_replace("\r", ' ', $text);
    return $text;
}
?>
