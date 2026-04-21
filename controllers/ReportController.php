<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';
require_once CLASSES_DIR . '/Report.php';

class ReportController
{
    private Report   $reportModel;
    private Database $db;
    private int      $orgId;          // ← nuevo

    public function __construct(int $orgId = 0)   // ← recibe orgId
    {
        $this->reportModel = new Report();
        $this->db          = Database::getInstance();
        $this->orgId       = $orgId;
    }

    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }

        $descripcion = trim($_POST['descripcion'] ?? '');
        $tipoRiesgo  = trim($_POST['tipo_riesgo'] ?? '');
        $files       = $_FILES['evidencias'] ?? null;

        if (!$this->hasAtLeastOneValidFile($files)) {
            http_response_code(422);
            echo json_encode(['error' => 'Debes adjuntar al menos una evidencia.']);
            return;
        }

        $tipoRiesgoId = $this->reportModel->resolveRiskTypeId($tipoRiesgo);
        if ($tipoRiesgo !== '' && $tipoRiesgoId === null) {
            http_response_code(422);
            echo json_encode(['error' => 'Tipo de riesgo no reconocido. Elige otra categoría.']);
            return;
        }

        $data = [
            'descripcion'              => $descripcion,
            'tipo_riesgo_id'           => $tipoRiesgoId,
            'organizacion_asignada_id' => $this->orgId,
        ];

        $metadata = [
            'hash_ip'                 => $this->resolveIpHash(),
            'ubicacion_aproximada_ip' => $this->resolveIpLocation(),
            'ubicacion_descripcion'   => trim($_POST['ubicacion_descripcion'] ?? ''),
            'navegador'               => $this->parseBrowserName($_SERVER['HTTP_USER_AGENT'] ?? ''),
            'sistema_operativo'       => $this->parseOperatingSystem($_SERVER['HTTP_USER_AGENT'] ?? ''),
            'agente_usuario'          => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'latitud'                 => $this->resolveFloat($_POST['latitud'] ?? null),
            'longitud'                => $this->resolveFloat($_POST['longitud'] ?? null),
            'precision_metros'        => $this->resolveFloat($_POST['precision_metros'] ?? null),
            'fuente_ubicacion'        => trim($_POST['fuente_ubicacion'] ?? 'ip'),
            'datos_exif'              => trim($_POST['datos_exif'] ?? ''),
        ];

        try {
            $reportId = $this->reportModel->create($data);
            $saved    = $this->reportModel->saveEvidences($reportId, $files);

            if ($saved < 1) {
                http_response_code(422);
                echo json_encode(['error' => 'No se pudo guardar ninguna evidencia válida.']);
                return;
            }

            $this->reportModel->saveMetadata($reportId, $metadata);
            echo json_encode(['success' => true]);

        } catch (Throwable $e) {
            http_response_code(500);
            $msg = env('APP_DEBUG', 'false') === 'true'
                ? $e->getMessage()
                : 'Error interno al enviar el reporte.';
            echo json_encode(['error' => $msg]);
        }
    }

    public function getTypes(): void
    {
        echo json_encode($this->reportModel->getTypes());
    }

    private function resolveFloat($value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    private function resolveIpAddress(): ?string
    {
        $ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
        if (!$ip) {
            return null;
        }

        if (strpos($ip, ',') !== false) {
            $ip = trim(explode(',', $ip)[0]);
        }

        return $ip;
    }

    private function resolveIpHash(): ?string
    {
        $ip = $this->resolveIpAddress();
        return $ip ? hash('sha256', $ip) : null;
    }

    private function resolveIpLocation(): ?string
    {
        if (function_exists('geoip_record_by_name')) {
            $ip = $this->resolveIpAddress();
            $record = @geoip_record_by_name($ip);
            if ($record && !empty($record['city'])) {
                $parts = array_filter([$record['city'], $record['region'], $record['country_name']]);
                return implode(', ', $parts);
            }
        }

        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            return trim($_SERVER['HTTP_CF_IPCOUNTRY']);
        }

        if (!empty($_SERVER['GEOIP_COUNTRY_NAME'])) {
            return trim($_SERVER['GEOIP_COUNTRY_NAME']);
        }

        return null;
    }

    private function parseBrowserName(string $ua): ?string
    {
        if (stripos($ua, 'Firefox') !== false) {
            return 'Firefox';
        }
        if (stripos($ua, 'Chrome') !== false && stripos($ua, 'Edge') === false && stripos($ua, 'OPR') === false) {
            return 'Chrome';
        }
        if (stripos($ua, 'Safari') !== false && stripos($ua, 'Chrome') === false) {
            return 'Safari';
        }
        if (stripos($ua, 'Edge') !== false) {
            return 'Edge';
        }
        if (stripos($ua, 'OPR') !== false || stripos($ua, 'Opera') !== false) {
            return 'Opera';
        }
        return null;
    }

    private function parseOperatingSystem(string $ua): ?string
    {
        if (stripos($ua, 'Windows') !== false) {
            return 'Windows';
        }
        if (stripos($ua, 'Android') !== false) {
            return 'Android';
        }
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false || stripos($ua, 'iPod') !== false) {
            return 'iOS';
        }
        if (stripos($ua, 'Mac OS X') !== false) {
            return 'macOS';
        }
        if (stripos($ua, 'Linux') !== false) {
            return 'Linux';
        }
        return null;
    }

    private function getTrackingCode(int $id): ?string
    {
        $row = $this->db->queryOne(
            'SELECT codigo_seguimiento FROM reportes WHERE id = ?',
            'i',
            [$id]
        );

        return $row['codigo_seguimiento'] ?? null;
    }

    private function hasAtLeastOneValidFile(?array $files): bool
    {
        if (!$files || empty($files['name'])) {
            return false;
        }

        if (is_array($files['name'])) {
            foreach ($files['name'] as $index => $name) {
                if (!empty($name) && (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK)) {
                    return true;
                }
            }
            return false;
        }

        return !empty($files['name']) && (($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK);
    }
}