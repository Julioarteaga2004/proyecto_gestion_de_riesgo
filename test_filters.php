<?php
/**
 * test_filters.php - Prueba rápida de los endpoints de API via HTTP
 */

$base_url = 'http://localhost:8012/SRARO-AVANCE6/public/api/reports.php';

// Simulación de diferentes acciones
$tests = [
    ['action' => 'get_stats'],
    ['action' => 'get_trends'],
    ['action' => 'get_reports_by_status'],
    ['action' => 'get_reports_by_priority'],
    ['action' => 'get_reports_by_risk_type'],
    ['action' => 'get_validated_reports', 'date_from' => '', 'date_to' => '', 'limit' => 10],
    ['action' => 'get_validated_reports', 'date_from' => '2026-04-01', 'date_to' => '2026-04-06', 'limit' => 10],
    ['action' => 'export_json', 'date_from' => '', 'date_to' => ''],
];

echo "<pre>\n";
echo "PRUEBAS DE FILTROS Y API\n";
echo "========================\n\n";

foreach ($tests as $idx => $test) {
    echo "Test #" . ($idx + 1) . ": " . $test['action'] . "\n";
    echo str_repeat("-", 50) . "\n";
    
    try {
        $ch = curl_init($base_url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($test),
            CURLOPT_TIMEOUT => 10,
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            echo "✗ CURL ERROR: $error\n";
        } elseif ($http_code !== 200) {
            echo "✗ HTTP ERROR: $http_code\n";
            echo "Response (first 200 chars): " . substr($response, 0, 200) . "\n";
        } else {
            $data = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "✗ JSON ERROR: " . json_last_error_msg() . "\n";
                echo "Response (first 200 chars): " . substr($response, 0, 200) . "\n";
            } else {
                if ($data['success']) {
                    echo "✓ ÉXITO\n";
                    if (isset($data['stats'])) {
                        echo "  Pendientes: " . ($data['stats']['pendientes'] ?? '?') . "\n";
                        echo "  Validados hoy: " . ($data['stats']['validados_hoy'] ?? '?') . "\n";
                    }
                    if (isset($data['trends'])) {
                        echo "  Tendencias: " . count($data['trends'] ?? []) . " registros\n";
                    }
                    if (isset($data['by_status'])) {
                        echo "  Por estado: " . count($data['by_status'] ?? []) . " estados\n";
                    }
                    if (isset($data['by_priority'])) {
                        echo "  Por prioridad: " . count($data['by_priority'] ?? []) . " niveles\n";
                    }
                    if (isset($data['by_risk_type'])) {
                        echo "  Por tipo de riesgo: " . count($data['by_risk_type'] ?? []) . " tipos\n";
                    }
                    if (isset($data['reports'])) {
                        echo "  Reportes validados: " . count($data['reports'] ?? []) . " reportes\n";
                    }
                    if (isset($data['data'])) {
                        echo "  Datos para exportar: " . count($data['data'] ?? []) . " registros\n";
                    }
                } else {
                    echo "✗ API ERROR: " . ($data['message'] ?? 'Error desconocido') . "\n";
                }
            }
        }
    } catch (Exception $e) {
        echo "✗ EXCEPCIÓN: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "========================\n";
echo "Pruebas completadas\n";
echo "</pre>";
?>
