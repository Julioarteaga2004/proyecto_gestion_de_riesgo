<?php
// Descargar dompdf ZIP manual
$zipUrl = 'https://github.com/dompdf/dompdf/releases/download/v2.0.1/dompdf_2-0-1.tar.bz2';
$targetPath = dirname(__DIR__) . '/vendor/';

echo "Este script necesita descargar dompdf manualmente.<br>";
echo "Descarga desde: $zipUrl<br>";
echo "Y extrae en: $targetPath<br>";
echo "<br>";
echo "Alternativamente, voy a crear una carpeta fonts/ para FPDF...<br>";

// Crear carpeta fonts necesaria para FPDF
@mkdir($targetPath . 'fpdf/font', 0755, true);

// Crear archivo de fuente mínima (dummy)
$fontDir = $targetPath . 'fpdf/font/';

// Arial.php (fuente mínima)
$arialFont = "<?php\n" . 
"\$desc = array(\n" .
"  'Ascent' => 931,\n" .
"  'Descent' => -225,\n" .
"  'CapHeight' => 718,\n" .
"  'Flags' => 32,\n" .
"  'FontBBox' => '[-665 -325 2000 931]',\n" .
"  'ItalicAngle' => 0,\n" .
"  'StemV' => 70,\n" .
"  'MissingWidth' => 500\n" .
");\n" .
"\$cw = array();\n" .
"for(\$i = 0; \$i <= 255; \$i++)\n" .
"  \$cw[chr(\$i)] = 500;\n" .
"\n" .
"\$enc = 'cp1252';\n" .
"\$uv = array();\n" .
"?>";

file_put_contents($fontDir . 'arial.php', $arialFont);
echo "✓ Creada carpeta fonts/<br>";
echo "✓ Creado archivo arial.php<br>";
?>
