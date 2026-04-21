<?php

require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

class Report
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ----------------------------------------------------------------
    // Crear reporte + asignar tipo(s) de riesgo
    // ----------------------------------------------------------------
    public function create(array $data): int
    {
        $descripcion = $data['descripcion'] ?? '';
        $orgId       = (int) ($data['organizacion_asignada_id'] ?? 0);

        // El SP inserta el reporte y expone el nuevo id vía OUT
        $reportId = $this->db->callProcOut(
            'sp_reportes_crear',
            'si',
            [$descripcion, $orgId]
        );

        // Asociar tipo(s) de riesgo si se proporcionaron
        if (!empty($data['tipo_riesgo_id'])) {
            $tipoIds = is_array($data['tipo_riesgo_id'])
                ? $data['tipo_riesgo_id']
                : [$data['tipo_riesgo_id']];

            foreach ($tipoIds as $tipoId) {
                $this->db->callProc(
                    'sp_reportes_tipos_agregar',
                    'ii',
                    [$reportId, (int) $tipoId]
                );
            }
        }

        return $reportId;
    }

    // ----------------------------------------------------------------
    // Guardar evidencias
    // ----------------------------------------------------------------
    public function saveEvidences(int $reportId, array $files): int
    {
        $uploadDir = UPLOADS_DIR . '/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $maxFiles    = (int) env('UPLOAD_MAX_FILES', 5);
        $maxBytes    = (int) env('UPLOAD_MAX_BYTES', 52428800);
        $allowedMime = array_map(
            'trim',
            explode(',', env(
                'UPLOAD_ALLOWED_MIME',
                'image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,audio/mpeg,audio/mp3,audio/wav,audio/webm,audio/ogg,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain'
            ))
        );
        $savedCount = 0;

        foreach ($this->normalizeFilesArray($files) as $file) {
            if ($savedCount >= $maxFiles) break;

            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;

            $tmpName      = $file['tmp_name'];
            $fileSize     = (int) $file['size'];
            $originalName = $file['name'];
            $extension    = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $mimeType     = $this->detectMimeType($tmpName, $file['type'] ?? 'application/octet-stream');

            if ($fileSize <= 0 || $fileSize > $maxBytes) continue;
            if (!in_array($mimeType, $allowedMime, true))  continue;

            $safeBase   = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
            $uniqueName = uniqid('ev_', true) . '_' . $safeBase . ($extension ? '.' . $extension : '');
            $filePath   = $uploadDir . $uniqueName;

            if (move_uploaded_file($tmpName, $filePath)) {
                $this->db->callProcOut(
                    'sp_evidencias_reporte_crear',
                    'issssi',    // i,s,s,s,s,i = 6 chars ✓
                    [
                        $reportId,
                        $originalName,
                        'uploads/' . $uniqueName,
                        $this->resolveEvidenceType($mimeType),
                        $mimeType,
                        $fileSize,
                    ]
                );  
                $savedCount++;
            }
        }

        return $savedCount;
    }

    // ----------------------------------------------------------------
    // Guardar metadatos del reporte
    // ----------------------------------------------------------------
    public function saveMetadata(int $reportId, array $metadata): void
    {
        $datosExif = null;
        if (!empty($metadata['datos_exif'])) {
            $datosExif = is_string($metadata['datos_exif'])
                ? $metadata['datos_exif']
                : json_encode($metadata['datos_exif'], JSON_UNESCAPED_UNICODE);
        }

        $fieldValues = [
            'reporte_id'              => $reportId,
            'hash_ip'                 => $metadata['hash_ip'] ?? null,
            'ubicacion_aproximada_ip' => $metadata['ubicacion_aproximada_ip'] ?? null,
            'ubicacion_descripcion'   => $metadata['ubicacion_descripcion'] ?? null,
            'navegador'               => $metadata['navegador'] ?? null,
            'sistema_operativo'       => $metadata['sistema_operativo'] ?? null,
            'agente_usuario'          => $metadata['agente_usuario'] ?? null,
            'latitud'                 => $metadata['latitud'] ?? null,
            'longitud'                => $metadata['longitud'] ?? null,
            'precision_metros'        => $metadata['precision_metros'] ?? null,
            'fuente_ubicacion'        => $metadata['fuente_ubicacion'] ?? null,
            'datos_exif'              => $datosExif,
        ];

        $columns = [];
        $placeholders = [];
        $types = '';
        $values = [];

        foreach ($fieldValues as $column => $value) {
            if ($this->columnExists('metadatos_reporte', $column)) {
                $columns[] = $column;
                $placeholders[] = '?';

                if (in_array($column, ['reporte_id'], true)) {
                    $types .= 'i';
                } elseif (in_array($column, ['latitud', 'longitud', 'precision_metros'], true)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }

                $values[] = $value;
            }
        }

        if (empty($columns)) {
            return;
        }

        $sql = sprintf(
            'INSERT INTO metadatos_reporte (%s) VALUES (%s)',
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $this->db->execute($sql, $types, $values);
    }

    private function columnExists(string $table, string $column): bool
    {
        $row = $this->db->queryOne(
            'SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ? LIMIT 1',
            'ss',
            [$table, $column]
        );

        return $row !== null;
    }

    // ----------------------------------------------------------------
    // Listar tipos de riesgo activos
    // ----------------------------------------------------------------
    public function getTypes(): array
    {
        return $this->db->callProcFetchAll('sp_tipos_riesgo_listar', 'i', [1]);
    }

    // ----------------------------------------------------------------
    // Resolver tipo de riesgo por nombre (para el componente público)
    // ----------------------------------------------------------------
    public function resolveRiskTypeId(string $riskName): ?int
    {
        $riskName = trim($riskName);
        if ($riskName === '') {
            return null;
        }

        $row = $this->db->queryOne(
            'SELECT id FROM tipos_riesgo WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(?)) LIMIT 1',
            's',
            [$riskName]
        );

        if ($row) {
            return (int) $row['id'];
        }

        // Si el tipo de riesgo no existe en la base de datos, crear uno nuevo automáticamente.
        $this->db->execute(
            'INSERT INTO tipos_riesgo (nombre, descripcion, activo) VALUES (?, ?, 1)',
            'ss',
            [$riskName, 'Tipo de riesgo creado automáticamente desde el formulario público.']
        );

        return $this->db->lastInsertId();
    }

    // ----------------------------------------------------------------
    // Privados
    // ----------------------------------------------------------------

    private function normalizeFilesArray(array $files): array
    {
        if (!is_array($files['name'] ?? null)) {
            return [$files];
        }

        $normalized = [];
        foreach ($files['name'] as $i => $name) {
            $normalized[] = [
                'name'     => $name,
                'type'     => $files['type'][$i]     ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error'    => $files['error'][$i]    ?? UPLOAD_ERR_NO_FILE,
                'size'     => $files['size'][$i]     ?? 0,
            ];
        }
        return $normalized;
    }

    private function detectMimeType(string $tmpName, string $fallback): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = finfo_file($finfo, $tmpName) ?: $fallback;
                finfo_close($finfo);
                return $mime;
            }
        }
        return $fallback;
    }

    private function resolveEvidenceType(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) return 'imagen';
        if (str_starts_with($mimeType, 'video/')) return 'video';
        if (str_starts_with($mimeType, 'audio/')) return 'audio';
        return 'documento';
    }
}
