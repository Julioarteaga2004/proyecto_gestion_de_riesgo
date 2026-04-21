<?php
// Script para descargar FPDF completo

$zipUrl = 'https://github.com/setasoda/FPDF_Unicode/archive/refs/heads/master.zip';
$zipFile = '/tmp/fpdf.zip';
$extractPath = dirname(__DIR__) . '/vendor/fpdf_complete';

// Si la carpeta ya existe, solo verifica
if (is_dir($extractPath . '/FPDF_Unicode-master')) {
    echo "✓ FPDF ya está descargado<br>";
    echo "Carpeta: " . $extractPath . "/FPDF_Unicode-master<br>";
    
    // Verificar que existe la carpeta font
    if (is_dir($extractPath . '/FPDF_Unicode-master/font')) {
        echo "✓ Carpeta font encontrada<br>";
    } else {
        echo "✗ Carpeta font NO encontrada<br>";
    }
} else {
    echo "Descargando FPDF...";
}
?>
