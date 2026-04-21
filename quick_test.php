<?php
// Prueba rápida del endpoint arreglado
$tests = [
    'get_validated_reports (sin filtros)',
    'get_validated_reports (con fecha)',
    'export_json (sin filtros)',
];

foreach ($tests as $idx => $testName) {
    echo "\n" . ($idx + 1) . ". " . $testName . "\n";
    echo str_repeat("-", 50) . "\n";
    
    $data = [];
    
    if (strpos($testName, 'get_validated_reports') !== false) {
        if (strpos($testName, 'con fecha') !== false) {
            $data = ['action' => 'get_validated_reports', 'date_from' => '2026-04-01', 'date_to' => '2026-04-06', 'limit' => 5];
        } else {
            $data = ['action' => 'get_validated_reports', 'limit' => 5];
        }
    } elseif (strpos($testName, 'export_json') !== false) {
        $data = ['action' => 'export_json'];
    }
    
    $ch = curl_init('http://localhost:8012/SRARO-AVANCE6/public/api/reports.php');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_TIMEOUT => 10,
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200) {
        echo "HTTP $http_code\n";
        echo $response . "\n";
    } else {
        $json = json_decode($response, true);
        if ($json['success']) {
            echo "✓ ÉXITO\n";
            if (isset($json['reports'])) {
                echo "  Reportes: " . count($json['reports']) . "\n";
            }
            if (isset($json['data'])) {
                echo "  Datos: " . count($json['data']) . "\n";
            }
        } else {
            echo "✗ ERROR: " . ($json['error'] ?? $json['message']) . "\n";
        }
    }
}
?>
