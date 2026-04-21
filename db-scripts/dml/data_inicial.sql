-- Insertar organizaciones de ejemplo
use sraro_a6;
-- ============================================================
-- CONFIGURACIÓN DEL SISTEMA
-- ============================================================
INSERT INTO configuracion_sistema (clave, valor, descripcion) VALUES
    ('max_archivos_por_reporte',  '5',
        'Número máximo de archivos adjuntos permitidos por reporte.'),
    ('max_tamano_archivo_bytes',  '52428800',
        'Tamaño máximo permitido por archivo en bytes (valor por defecto: 50 MB).'),
    ('tipos_mime_permitidos',
        'image/jpeg,image/png,video/mp4,audio/mpeg,audio/wav,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'Lista de tipos MIME aceptados para evidencias, separados por coma.'),
    ('frecuencia_estadisticas_seg', '300',
        'Intervalo en segundos entre actualizaciones del panel de estadísticas.'),
    ('duracion_magic_link_min',   '15',
        'Tiempo de vigencia en minutos de un enlace de acceso único (magic link).'),
    ('duracion_sesion_horas',     '8',
        'Duración máxima de una sesión autenticada antes de expirar automáticamente.');

-- ============================================================
-- ROLES
-- ============================================================
INSERT INTO roles (nombre, descripcion, es_sistema) VALUES
    ('admin_usuarios',
        'Gestiona cuentas de usuario, asignación de roles y configuración de la organización.', 1),
    ('inspector_reportes',
        'Visualiza, filtra y valida los reportes anónimos entrantes.', 1),
    ('analista_casos',
        'Agrupa reportes en casos de estudio y gestiona su ciclo de vida completo.', 1),
    ('analista_estadisticas',
        'Consulta estadísticas, identifica tendencias y exporta datos en PDF/JSON.', 1),
    ('soporte_tecnico',
        'Administración técnica global del sistema. Sin acceso a reportes ni datos sensibles.', 1);

-- ============================================================
-- Tipos de riesgo
-- ============================================================
INSERT INTO tipos_riesgo (nombre, descripcion) VALUES
    ('Físico',      'Ruido, temperatura, vibraciones, iluminación, radiación'),
    ('Químico',     'Exposición a sustancias tóxicas, gases, polvos, humos'),
    ('Biológico',   'Contacto con agentes biológicos: virus, bacterias, hongos'),
    ('Ergonómico',  'Posturas inadecuadas, esfuerzo físico repetitivo, levantamiento de cargas'),
    ('Psicosocial', 'Estrés laboral, acoso, carga de trabajo excesiva'),
    ('Seguridad',   'Riesgo de accidentes por condiciones inseguras en el entorno de trabajo'),
    ('Mecánico', 'Riesgos asociados al uso de maquinaria, herramientas o equipos que pueden causar accidentes.'),
    ('Eléctrico', 'Riesgos por contacto con corriente eléctrica, cortocircuitos o instalaciones defectuosas.'),
    ('Locativo', 'Condiciones inseguras en las instalaciones como pisos resbalosos, desorden o mala señalización.');
