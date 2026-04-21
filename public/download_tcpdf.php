<?php
// Descargar TCPDF (mejor que FPDF - incluye todo)
$url = 'https://github.com/tecnickcom/TCPDF/archive/refs/tags/6.4.5.zip';
$zipPath = dirname(__DIR__) . '/vendor/tcpdf.zip';
$extractPath = dirname(__DIR__) . '/vendor';

echo "Descargando TCPDF...<br>";

// Usar curl si está disponible
if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($ch);
    curl_close($ch);
    
    if ($data) {
        file_put_contents($zipPath, $data);
        echo "✓ Descargado<br>";
        
        // Extraer
        $zip = new ZipArchive();
        if ($zip->open($zipPath) === true) {
            $zip->extractTo($extractPath);
            $zip->close();
            unlink($zipPath);
            echo "✓ Extraído<br>";
            echo "Ubicación: " . $extractPath . "/TCPDF-6.4.5<br>";
        }
    } else {
        echo "✗ Error descargando<br>";
    }
} else {
    echo "✗ cURL no disponible<br>";
    echo "Por favor descarga manualmente: $url";
}
?>
