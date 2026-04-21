-- ============================================================
--  SISTEMA DE REPORTES ANÓNIMOS DE RIESGOS OCUPACIONALES
--  Motor:      MySQL 8.0+
--  Charset:    utf8mb4 / utf8mb4_unicode_ci
-- ============================================================

USE sraro_a6;

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES 'utf8mb4';


-- ============================================================
-- SECCIÓN 1: CONFIGURACIÓN DEL SISTEMA
-- ============================================================

CREATE TABLE configuracion_sistema (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave           VARCHAR(100) NOT NULL UNIQUE
                        COMMENT 'Identificador único del parámetro. Convención: snake_case.',
    valor           TEXT NOT NULL
                        COMMENT 'Valor en texto plano. La capa de aplicación convierte al tipo correcto.',
    descripcion     TEXT
                        COMMENT 'Propósito y valores esperados del parámetro.',
    actualizado_en  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Parámetros globales del sistema. Permite ajustar límites operativos sin modificar código.';


-- ============================================================
-- SECCIÓN 2: ORGANIZACIONES
-- Empresas registradas en el sistema.
-- ============================================================

CREATE TABLE organizaciones (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(255) NOT NULL
                        COMMENT 'Razón social o nombre legal de la empresa.',
    direccion       TEXT
                        COMMENT 'Dirección física de la organización.',
    ciudad          VARCHAR(100),
    pais            VARCHAR(100),
    latitud         DECIMAL(10, 8)
                        COMMENT 'Latitud del punto de referencia de la organización. Uso: análisis de ubicación aproximada de reportes, no enrutamiento.',
    longitud        DECIMAL(11, 8)
                        COMMENT 'Longitud del punto de referencia de la organización. Uso: análisis de ubicación aproximada de reportes, no enrutamiento.',
    radio_metros    INT UNSIGNED DEFAULT 500
                        COMMENT 'Radio en metros alrededor del punto de referencia. Usado en análisis Haversine interno para validar plausibilidad geográfica de reportes.',
    activa          TINYINT(1) DEFAULT 1
                        COMMENT '0 = organización suspendida; el middleware rechaza requests con su organizacion_id.',
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Empresas registradas. Enrutamiento por query param ?empresa=<id>. Geolocalización para análisis interno.';


-- ============================================================
-- SECCIÓN 3: ROLES Y PERMISOS (RBAC)
-- ============================================================

CREATE TABLE roles (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL UNIQUE
                    COMMENT 'Identificador único del rol. Convención: snake_case.',
    descripcion TEXT
                    COMMENT 'Alcance y responsabilidades del rol.',
    es_sistema  TINYINT(1) DEFAULT 0
                    COMMENT '1 = rol predefinido; no puede eliminarse ni renombrarse.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Roles predefinidos del sistema. Cada rol agrupa permisos específicos del componente privado.';


CREATE TABLE permisos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(150) NOT NULL UNIQUE
                    COMMENT 'Clave única del permiso. Convención: verbo_objeto en snake_case.',
    descripcion TEXT
                    COMMENT 'Acción que habilita este permiso.',
    modulo      VARCHAR(100)
                    COMMENT 'Módulo funcional al que pertenece (ej. reportes, casos, estadisticas).'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Catálogo de permisos granulares asignados a roles a través de roles_permisos.';


CREATE TABLE roles_permisos (
    rol_id      INT UNSIGNED NOT NULL,
    permiso_id  INT UNSIGNED NOT NULL,
    PRIMARY KEY (rol_id, permiso_id),
    CONSTRAINT fk_rp_rol     FOREIGN KEY (rol_id)     REFERENCES roles(id)    ON DELETE CASCADE,
    CONSTRAINT fk_rp_permiso FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Relación muchos-a-muchos entre roles y permisos.';


-- ============================================================
-- SECCIÓN 4: USUARIOS
-- ============================================================

CREATE TABLE usuarios (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organizacion_id     INT UNSIGNED
                            COMMENT 'Organización del usuario. NULL únicamente para soporte_tecnico (visibilidad global).',
    nombre_completo     VARCHAR(255) NOT NULL,
    correo              VARCHAR(255) NOT NULL UNIQUE
                            COMMENT 'Correo institucional en texto plano. Siempre ofuscar al exponer en consultas o interfaces.',
    activo              TINYINT(1) DEFAULT 1
                            COMMENT '0 = cuenta suspendida; los intentos de autenticación son rechazados.',
    creado_en           DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ultimo_acceso_en    DATETIME
                            COMMENT 'Marca de tiempo del último inicio de sesión exitoso.',
    creado_por          INT UNSIGNED
                            COMMENT 'ID del usuario que registró esta cuenta.',
    CONSTRAINT fk_usu_org     FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id) ON DELETE SET NULL,
    CONSTRAINT fk_usu_creador FOREIGN KEY (creado_por)      REFERENCES usuarios(id)       ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Usuarios del componente privado. Autenticación por magic link; correo en texto plano con ofuscación en capa de consulta.';


CREATE TABLE usuarios_roles (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id   INT UNSIGNED NOT NULL,
    rol_id       INT UNSIGNED NOT NULL,
    asignado_en  DATETIME DEFAULT CURRENT_TIMESTAMP,
    asignado_por INT UNSIGNED
                     COMMENT 'ID del usuario que realizó la asignación.',
    UNIQUE KEY uq_usuario_rol (usuario_id, rol_id),
    CONSTRAINT fk_ur_usuario  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_ur_rol      FOREIGN KEY (rol_id)      REFERENCES roles(id)    ON DELETE CASCADE,
    CONSTRAINT fk_ur_asignado FOREIGN KEY (asignado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Asignación de roles a usuarios (muchos-a-muchos). Para revocar un rol se elimina la fila.';


-- ============================================================
-- SECCIÓN 5: AUTENTICACIÓN — MAGIC LINK Y SESIONES
-- ============================================================

CREATE TABLE enlaces_acceso (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED NOT NULL,
    hash_token      VARCHAR(255) NOT NULL UNIQUE
                        COMMENT 'Hash SHA-256 del token enviado por correo. El token original nunca se persiste.',
    expira_en       DATETIME NOT NULL
                        COMMENT 'Vigencia configurable en configuracion_sistema (duracion_magic_link_min).',
    usado_en        DATETIME
                        COMMENT 'NULL indica que el enlace aún no ha sido usado.',
    ip_solicitante  VARCHAR(50),
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ea_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tokens de acceso único enviados por correo. Queda invalidado al usarse o al superar su expiración.';


CREATE TABLE sesiones (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id          INT UNSIGNED NOT NULL,
    hash_token_sesion   VARCHAR(255) NOT NULL UNIQUE
                            COMMENT 'Hash del token de sesión transmitido en cookie o header Authorization.',
    ip_address          VARCHAR(50),
    agente_usuario      TEXT,
    creado_en           DATETIME DEFAULT CURRENT_TIMESTAMP,
    expira_en           DATETIME NOT NULL
                            COMMENT 'Configurable en configuracion_sistema (duracion_sesion_horas).',
    ultima_actividad_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    revocada            TINYINT(1) DEFAULT 0
                            COMMENT '1 = sesión cerrada manualmente o invalidada por el sistema.',
    CONSTRAINT fk_ses_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Sesiones activas tras login exitoso por magic link. Cada autenticación crea una sesión independiente.';


-- ============================================================
-- SECCIÓN 6: Tipos de riesgo
-- ============================================================

CREATE TABLE tipos_riesgo (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(150) NOT NULL
                    COMMENT 'Nombre del tipo de riesgo (ej. Físico, Químico, Ergonómico).',
    descripcion TEXT,
    activo      TINYINT(1) DEFAULT 1
                    COMMENT '0 = tipo desactivado; no aparece en el formulario de reporte.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Catálogo de tipos de riesgo ocupacional para clasificar reportes.';



-- ============================================================
-- SECCIÓN 7: REPORTES ANÓNIMOS
-- ============================================================

CREATE TABLE reportes (
    id                       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    descripcion              TEXT NOT NULL
                                 COMMENT 'Descripción del riesgo. Único campo obligatorio del formulario público.',
    estado                   VARCHAR(50) NOT NULL DEFAULT 'pending_validation'
                                 COMMENT 'Estado del ciclo de vida: pending_validation, valido, invalido, en_analisis, resuelto.',
    prioridad                VARCHAR(20) NOT NULL DEFAULT 'normal'
                                 COMMENT 'Urgencia asignada en la validación. Valores: normal, alto, critico.',
    organizacion_asignada_id INT UNSIGNED NOT NULL
                                 COMMENT 'Organización receptora. Resuelta del query param ?empresa=<id> por el middleware.',
    validado_por             INT UNSIGNED
                                 COMMENT 'ID del Inspector que procesó el reporte.',
    validado_en              DATETIME,
    notas_validacion         TEXT
                                 COMMENT 'Justificación del Inspector al marcar el reporte como válido o inválido.',
    creado_en                DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en           DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_rep_org       FOREIGN KEY (organizacion_asignada_id) REFERENCES organizaciones(id) ON DELETE RESTRICT,
    CONSTRAINT fk_rep_validador FOREIGN KEY (validado_por)             REFERENCES usuarios(id)       ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tabla central del sistema. Sin datos de identificación personal. Organización asignada del query param ?empresa=<id>.';


-- ============================================================
-- SECCIÓN 7b: TIPOS DE RIESGO POR REPORTE (muchos-a-muchos)
-- ============================================================

CREATE TABLE reportes_tipos_riesgo (
    reporte_id      INT UNSIGNED NOT NULL,
    tipo_riesgo_id  INT UNSIGNED NOT NULL,
    asignado_en     DATETIME DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Momento en que se vinculó este tipo al reporte.',
    PRIMARY KEY (reporte_id, tipo_riesgo_id),
    CONSTRAINT fk_rtr_reporte FOREIGN KEY (reporte_id)     REFERENCES reportes(id)     ON DELETE CASCADE,
    CONSTRAINT fk_rtr_tipo    FOREIGN KEY (tipo_riesgo_id) REFERENCES tipos_riesgo(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tipos de riesgo asociados a cada reporte. Un reporte puede tener uno o varios tipos de riesgo.';


CREATE TABLE evidencias_reporte (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporte_id      INT UNSIGNED NOT NULL,
    nombre_archivo  VARCHAR(255) NOT NULL
                        COMMENT 'Nombre original del archivo subido por el reportante.',
    ruta_archivo    TEXT NOT NULL
                        COMMENT 'Ruta o clave en el almacenamiento externo. No se guardan binarios en BD.',
    tipo_archivo    VARCHAR(50) NOT NULL
                        COMMENT 'Categoría: imagen, video, audio, documento.',
    tipo_mime       VARCHAR(100),
    tamano_bytes    BIGINT UNSIGNED
                        COMMENT 'Validado contra max_tamano_archivo_bytes de configuracion_sistema.',
    subido_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ev_reporte FOREIGN KEY (reporte_id) REFERENCES reportes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Archivos multimedia adjuntos como evidencia. Se requiere al menos uno por reporte.';


CREATE TABLE metadatos_reporte (
    id                       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporte_id               INT UNSIGNED NOT NULL UNIQUE,
    hash_ip                  VARCHAR(255)
                                 COMMENT 'Hash SHA-256 de la IP del reportante. La IP original no se persiste.',
    ubicacion_aproximada_ip  VARCHAR(255)
                                 COMMENT 'Ciudad o región inferida por geolocalización de IP.',
    ubicacion_descripcion    TEXT
                                 COMMENT 'Ubicación escrita por el reportante en el formulario, por ejemplo área, pasillo o dirección breve.',
    navegador                VARCHAR(150),
    sistema_operativo        VARCHAR(100),
    agente_usuario           TEXT,
    latitud                  DECIMAL(10, 8)
                                 COMMENT 'Latitud capturada del navegador. Uso: análisis geográfico interno.',
    longitud                 DECIMAL(11, 8)
                                 COMMENT 'Longitud capturada del navegador. Uso: análisis geográfico interno.',
    precision_metros         DECIMAL(10, 2)
                                 COMMENT 'Margen de error de la geolocalización reportado por el navegador.',
    fuente_ubicacion         VARCHAR(50)
                                 COMMENT 'Método usado: gps_navegador, ip, exif o manual.',
    datos_exif               JSON
                                 COMMENT 'Subconjunto relevante de EXIF: fecha, modelo de cámara, coordenadas GPS si presentes.',
    capturado_en             DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_meta_reporte FOREIGN KEY (reporte_id) REFERENCES reportes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Metadatos técnicos capturados al enviar el reporte. Solo visible en componente privado.';


-- ============================================================
-- SECCIÓN 8: CASOS DE ESTUDIO
-- ============================================================

CREATE TABLE casos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organizacion_id INT UNSIGNED NOT NULL,
    titulo          VARCHAR(255) NOT NULL,
    descripcion     TEXT,
    prioridad       VARCHAR(20) NOT NULL DEFAULT 'normal'
                        COMMENT 'Niveles: normal, alto, critico.',
    estado          VARCHAR(50) NOT NULL DEFAULT 'abierto'
                        COMMENT 'Estados: abierto, en_analisis, resuelto.',
    creado_por      INT UNSIGNED,
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    cerrado_en      DATETIME,
    cerrado_por     INT UNSIGNED,
    CONSTRAINT fk_cas_org      FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_cas_creador  FOREIGN KEY (creado_por)      REFERENCES usuarios(id)        ON DELETE SET NULL,
    CONSTRAINT fk_cas_cerrador FOREIGN KEY (cerrado_por)     REFERENCES usuarios(id)        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Agrupación de reportes que describen el mismo riesgo subyacente. Gestionado por el Analista de Casos.';


-- ============================================================
-- SECCIÓN 8b: TIPOS DE RIESGO POR CASO (muchos-a-muchos).
-- ============================================================

CREATE TABLE casos_tipos_riesgo (
    caso_id         INT UNSIGNED NOT NULL,
    tipo_riesgo_id  INT UNSIGNED NOT NULL,
    asignado_en     DATETIME DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Momento en que se vinculó este tipo al caso.',
    PRIMARY KEY (caso_id, tipo_riesgo_id),
    CONSTRAINT fk_ctr_caso FOREIGN KEY (caso_id)        REFERENCES casos(id)        ON DELETE CASCADE,
    CONSTRAINT fk_ctr_tipo FOREIGN KEY (tipo_riesgo_id) REFERENCES tipos_riesgo(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tipos de riesgo asociados a cada caso. Un caso puede tener uno o varios tipos de riesgo.';


CREATE TABLE casos_reportes (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caso_id      INT UNSIGNED NOT NULL,
    reporte_id   INT UNSIGNED NOT NULL,
    agregado_por INT UNSIGNED,
    agregado_en  DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_caso_reporte (caso_id, reporte_id),
    CONSTRAINT fk_cr_caso      FOREIGN KEY (caso_id)      REFERENCES casos(id)    ON DELETE CASCADE,
    CONSTRAINT fk_cr_reporte   FOREIGN KEY (reporte_id)   REFERENCES reportes(id) ON DELETE CASCADE,
    CONSTRAINT fk_cr_agregador FOREIGN KEY (agregado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Relación muchos-a-muchos entre casos y reportes.';


CREATE TABLE notas_caso (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caso_id        INT UNSIGNED NOT NULL,
    usuario_id     INT UNSIGNED,
    nota           TEXT NOT NULL,
    creado_en      DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_nc_caso    FOREIGN KEY (caso_id)    REFERENCES casos(id)    ON DELETE CASCADE,
    CONSTRAINT fk_nc_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Notas internas de trabajo sobre el caso. Solo visibles en el componente privado.';


-- ============================================================
-- SECCIÓN 9: RESOLUCIÓN DE CASOS
-- ============================================================

CREATE TABLE resoluciones_caso (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caso_id           INT UNSIGNED NOT NULL,
    resuelto_por      INT UNSIGNED,
    descripcion       TEXT NOT NULL,
    tipo_intervencion VARCHAR(100)
                          COMMENT 'Categoría: tecnica, medica, psicologica, administrativa.',
    resuelto_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rc_caso    FOREIGN KEY (caso_id)      REFERENCES casos(id)    ON DELETE CASCADE,
    CONSTRAINT fk_rc_usuario FOREIGN KEY (resuelto_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Intervenciones que abordan el riesgo del caso. Soporta resoluciones parciales antes del cierre.';


CREATE TABLE evidencias_resolucion (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    resolucion_id  INT UNSIGNED NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo   TEXT NOT NULL,
    tipo_archivo   VARCHAR(50)
                       COMMENT 'Categoría: imagen, documento, otro.',
    tipo_mime      VARCHAR(100),
    tamano_bytes   BIGINT UNSIGNED,
    subido_en      DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_er_resolucion FOREIGN KEY (resolucion_id) REFERENCES resoluciones_caso(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Archivos que documentan la solución aplicada (fotografías, actas, informes técnicos).';


CREATE TABLE evidencias_validacion (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporte_id     INT UNSIGNED NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo   TEXT NOT NULL,
    tipo_mime      VARCHAR(100),
    tamano_bytes   BIGINT UNSIGNED,
    subido_en      DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ev_reporte FOREIGN KEY (reporte_id) REFERENCES reportes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Archivos que documentan la validación de reportes (fotografías de correcciones aplicadas).';


-- ============================================================
-- SECCIÓN 10: AUDITORÍA
-- ============================================================

CREATE TABLE bitacora_auditoria (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED
                        COMMENT 'NULL si fue acción automática del sistema o el usuario fue eliminado.',
    organizacion_id INT UNSIGNED,
    accion          VARCHAR(150) NOT NULL,
    entidad_tipo    VARCHAR(100),
    entidad_id      INT UNSIGNED,
    detalles        JSON
                        COMMENT 'Contexto adicional: estado anterior, cambios aplicados, filtros usados.',
    ip_address      VARCHAR(50),
    agente_usuario  TEXT,
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ba_usuario FOREIGN KEY (usuario_id)      REFERENCES usuarios(id)       ON DELETE SET NULL,
    CONSTRAINT fk_ba_org     FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Registro inmutable de auditoría. Quién hizo qué, cuándo y desde dónde. Solo para admin_usuarios.';


CREATE TABLE bitacora_exportaciones (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id        INT UNSIGNED,
    organizacion_id   INT UNSIGNED,
    formato           VARCHAR(50) NOT NULL
                          COMMENT 'Formato exportado: json, pdf_ejecutivo, pdf_operacional.',
    fecha_desde       DATE,
    fecha_hasta       DATE,
    filtros_aplicados JSON,
    ruta_archivo      TEXT,
    generado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    expira_en         DATETIME,
    CONSTRAINT fk_be_usuario FOREIGN KEY (usuario_id)      REFERENCES usuarios(id)       ON DELETE SET NULL,
    CONSTRAINT fk_be_org     FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Historial de exportaciones: quién exportó, filtros aplicados y vencimiento del archivo.';


-- ============================================================
-- SECCIÓN 11: ÍNDICES
-- ============================================================

-- Reportes: consultas frecuentes
CREATE INDEX idx_reportes_org_estado           ON reportes (organizacion_asignada_id, estado);
CREATE INDEX idx_reportes_creado_prioridad     ON reportes (creado_en DESC, prioridad);
CREATE INDEX idx_reportes_estado               ON reportes (estado);

-- Tipos de riesgo por reporte
CREATE INDEX idx_rtr_tipo                      ON reportes_tipos_riesgo (tipo_riesgo_id);

-- Tipos de riesgo por caso
CREATE INDEX idx_ctr_tipo                      ON casos_tipos_riesgo (tipo_riesgo_id);

-- Metadatos: acceso por reporte_id (relación 1-a-1)
CREATE INDEX idx_metadatos_reporte             ON metadatos_reporte (reporte_id);

-- Casos
CREATE INDEX idx_casos_org_estado              ON casos (organizacion_id, estado);
CREATE INDEX idx_casos_prioridad               ON casos (prioridad);

-- Autenticación
CREATE INDEX idx_sesiones_usuario              ON sesiones (usuario_id);
CREATE INDEX idx_sesiones_activas              ON sesiones (usuario_id, revocada);
CREATE INDEX idx_enlaces_hash                  ON enlaces_acceso (hash_token);
CREATE INDEX idx_enlaces_usuario               ON enlaces_acceso (usuario_id);

-- Auditoría
CREATE INDEX idx_bitacora_usuario_fecha        ON bitacora_auditoria (usuario_id, creado_en DESC);
CREATE INDEX idx_bitacora_entidad              ON bitacora_auditoria (entidad_tipo, entidad_id);
CREATE INDEX idx_bitacora_accion               ON bitacora_auditoria (accion);

-- Usuarios
CREATE INDEX idx_usuarios_org                  ON usuarios (organizacion_id);
CREATE INDEX idx_usuarios_correo               ON usuarios (correo);

SET FOREIGN_KEY_CHECKS = 1;
