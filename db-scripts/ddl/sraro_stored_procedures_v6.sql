-- ============================================================
--  SRARO — Procedimientos Almacenados CRUD
-- ============================================================

USE sraro_a6;
DELIMITER $$


-- ============================================================
-- 01. CONFIGURACION_SISTEMA
-- ============================================================

CREATE PROCEDURE sp_configuracion_obtener(
    IN p_clave VARCHAR(100)
)
BEGIN
    SELECT id, clave, valor, descripcion, actualizado_en
    FROM   configuracion_sistema
    WHERE  clave = p_clave;
END$$

CREATE PROCEDURE sp_configuracion_listar()
BEGIN
    SELECT id, clave, valor, descripcion, actualizado_en
    FROM   configuracion_sistema
    ORDER  BY clave;
END$$

CREATE PROCEDURE sp_configuracion_actualizar(
    IN p_clave        VARCHAR(100),
    IN p_valor        TEXT,
    IN p_descripcion  TEXT
)
BEGIN
    UPDATE configuracion_sistema
    SET    valor       = p_valor,
           descripcion = COALESCE(p_descripcion, descripcion)
    WHERE  clave = p_clave;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Parámetro de configuración no encontrado.';
    END IF;
END$$


-- ============================================================
-- 02. ORGANIZACIONES
--
-- CAMBIOS v6:
--   - subdominio eliminado de todos los SPs.
--   - sp_organizaciones_obtener_por_subdominio eliminado.
-- ============================================================

-- Crear organización
CREATE PROCEDURE sp_organizaciones_crear(
    IN  p_nombre        VARCHAR(255),
    IN  p_direccion     TEXT,
    IN  p_ciudad        VARCHAR(100),
    IN  p_pais          VARCHAR(100),
    IN  p_latitud       DECIMAL(10,8),
    IN  p_longitud      DECIMAL(11,8),
    IN  p_radio_metros  INT UNSIGNED,
    OUT p_nuevo_id      INT UNSIGNED
)
BEGIN
    INSERT INTO organizaciones
           (nombre, direccion, ciudad, pais,
            latitud, longitud, radio_metros)
    VALUES (p_nombre, p_direccion, p_ciudad, p_pais,
            p_latitud, p_longitud, COALESCE(p_radio_metros, 500));

    SET p_nuevo_id = LAST_INSERT_ID();
END$$

-- Obtener organización por ID
-- Usado por el middleware para validar ?empresa=<id>.
CREATE PROCEDURE sp_organizaciones_obtener(
    IN p_id INT UNSIGNED
)
BEGIN
    SELECT id, nombre, direccion, ciudad, pais,
           latitud, longitud, radio_metros,
           activa, creado_en, actualizado_en
    FROM   organizaciones
    WHERE  id = p_id;
END$$

-- Listar organizaciones
CREATE PROCEDURE sp_organizaciones_listar(
    IN p_solo_activas TINYINT(1)
)
BEGIN
    SELECT id, nombre, ciudad, pais,
           latitud, longitud, radio_metros,
           activa, creado_en
    FROM   organizaciones
    WHERE  (p_solo_activas IS NULL) OR (activa = p_solo_activas)
    ORDER  BY nombre;
END$$

-- Actualizar organización
CREATE PROCEDURE sp_organizaciones_actualizar(
    IN p_id            INT UNSIGNED,
    IN p_nombre        VARCHAR(255),
    IN p_direccion     TEXT,
    IN p_ciudad        VARCHAR(100),
    IN p_pais          VARCHAR(100),
    IN p_latitud       DECIMAL(10,8),
    IN p_longitud      DECIMAL(11,8),
    IN p_radio_metros  INT UNSIGNED
)
BEGIN
    UPDATE organizaciones
    SET    nombre       = COALESCE(p_nombre,       nombre),
           direccion    = COALESCE(p_direccion,    direccion),
           ciudad       = COALESCE(p_ciudad,       ciudad),
           pais         = COALESCE(p_pais,         pais),
           latitud      = COALESCE(p_latitud,      latitud),
           longitud     = COALESCE(p_longitud,     longitud),
           radio_metros = COALESCE(p_radio_metros, radio_metros)
    WHERE  id = p_id;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Organización no encontrada.';
    END IF;
END$$

-- Activar / desactivar organización
CREATE PROCEDURE sp_organizaciones_cambiar_estado(
    IN p_id     INT UNSIGNED,
    IN p_activa TINYINT(1)
)
BEGIN
    UPDATE organizaciones SET activa = p_activa WHERE id = p_id;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Organización no encontrada.';
    END IF;
END$$

-- Eliminar organización (físico)
CREATE PROCEDURE sp_organizaciones_eliminar(
    IN p_id INT UNSIGNED
)
BEGIN
    DELETE FROM organizaciones WHERE id = p_id;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Organización no encontrada.';
    END IF;
END$$


-- ============================================================
-- 03. ROLES
-- ============================================================

CREATE PROCEDURE sp_roles_listar()
BEGIN
    SELECT id, nombre, descripcion, es_sistema
    FROM   roles ORDER BY nombre;
END$$

CREATE PROCEDURE sp_roles_obtener(
    IN p_id INT UNSIGNED
)
BEGIN
    SELECT id, nombre, descripcion, es_sistema
    FROM   roles WHERE id = p_id;
END$$

CREATE PROCEDURE sp_roles_crear(
    IN  p_nombre      VARCHAR(100),
    IN  p_descripcion TEXT,
    OUT p_nuevo_id    INT UNSIGNED
)
BEGIN
    INSERT INTO roles (nombre, descripcion, es_sistema)
    VALUES (p_nombre, p_descripcion, 0);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_roles_actualizar(
    IN p_id           INT UNSIGNED,
    IN p_descripcion  TEXT
)
BEGIN
    IF (SELECT es_sistema FROM roles WHERE id = p_id) = 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Los roles del sistema no pueden modificarse.';
    END IF;
    UPDATE roles SET descripcion = COALESCE(p_descripcion, descripcion) WHERE id = p_id;
END$$

CREATE PROCEDURE sp_roles_eliminar(
    IN p_id INT UNSIGNED
)
BEGIN
    IF (SELECT es_sistema FROM roles WHERE id = p_id) = 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Los roles del sistema no pueden eliminarse.';
    END IF;
    DELETE FROM roles WHERE id = p_id;
END$$


-- ============================================================
-- 04. PERMISOS
-- ============================================================

CREATE PROCEDURE sp_permisos_crear(
    IN  p_nombre      VARCHAR(150),
    IN  p_descripcion TEXT,
    IN  p_modulo      VARCHAR(100),
    OUT p_nuevo_id    INT UNSIGNED
)
BEGIN
    INSERT INTO permisos (nombre, descripcion, modulo)
    VALUES (p_nombre, p_descripcion, p_modulo);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_permisos_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT id, nombre, descripcion, modulo FROM permisos WHERE id = p_id;
END$$

CREATE PROCEDURE sp_permisos_listar(IN p_modulo VARCHAR(100))
BEGIN
    SELECT id, nombre, descripcion, modulo FROM permisos
    WHERE  (p_modulo IS NULL) OR (modulo = p_modulo)
    ORDER  BY modulo, nombre;
END$$

CREATE PROCEDURE sp_permisos_actualizar(
    IN p_id          INT UNSIGNED,
    IN p_descripcion TEXT,
    IN p_modulo      VARCHAR(100)
)
BEGIN
    UPDATE permisos
    SET    descripcion = COALESCE(p_descripcion, descripcion),
           modulo      = COALESCE(p_modulo,      modulo)
    WHERE  id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permiso no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_permisos_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM permisos WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permiso no encontrado.';
    END IF;
END$$


-- ============================================================
-- 05. ROLES_PERMISOS
-- ============================================================

CREATE PROCEDURE sp_roles_permisos_asignar(
    IN p_rol_id INT UNSIGNED, IN p_permiso_id INT UNSIGNED
)
BEGIN
    INSERT IGNORE INTO roles_permisos (rol_id, permiso_id) VALUES (p_rol_id, p_permiso_id);
END$$

CREATE PROCEDURE sp_roles_permisos_listar_por_rol(IN p_rol_id INT UNSIGNED)
BEGIN
    SELECT p.id, p.nombre, p.descripcion, p.modulo
    FROM   roles_permisos rp JOIN permisos p ON p.id = rp.permiso_id
    WHERE  rp.rol_id = p_rol_id ORDER BY p.modulo, p.nombre;
END$$

CREATE PROCEDURE sp_roles_permisos_revocar(
    IN p_rol_id INT UNSIGNED, IN p_permiso_id INT UNSIGNED
)
BEGIN
    DELETE FROM roles_permisos WHERE rol_id = p_rol_id AND permiso_id = p_permiso_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Asignación rol-permiso no encontrada.';
    END IF;
END$$


-- ============================================================
-- 06. USUARIOS
-- ============================================================

CREATE PROCEDURE sp_usuarios_crear(
    IN  p_organizacion_id  INT UNSIGNED,
    IN  p_nombre_completo  VARCHAR(255),
    IN  p_correo           VARCHAR(255),
    IN  p_creado_por       INT UNSIGNED,
    OUT p_nuevo_id         INT UNSIGNED
)
BEGIN
    IF EXISTS (SELECT 1 FROM usuarios WHERE correo = LOWER(TRIM(p_correo))) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ya existe un usuario con ese correo.';
    END IF;

    INSERT INTO usuarios (organizacion_id, nombre_completo, correo, creado_por)
    VALUES (p_organizacion_id, p_nombre_completo, LOWER(TRIM(p_correo)), p_creado_por);

    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_usuarios_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT u.id, u.organizacion_id, o.nombre AS organizacion,
           u.nombre_completo,
           fn_ofuscar_correo(u.correo) AS correo,
           u.activo, u.creado_en, u.actualizado_en,
           u.ultimo_acceso_en, u.creado_por
    FROM   usuarios u LEFT JOIN organizaciones o ON o.id = u.organizacion_id
    WHERE  u.id = p_id;
END$$

CREATE PROCEDURE sp_usuarios_obtener_por_correo(IN p_correo VARCHAR(255))
BEGIN
    SELECT u.id, u.organizacion_id, o.nombre AS organizacion,
           u.correo, u.nombre_completo, u.activo,
           u.creado_en, u.ultimo_acceso_en
    FROM   usuarios u LEFT JOIN organizaciones o ON o.id = u.organizacion_id
    WHERE  u.correo = LOWER(TRIM(p_correo));
END$$

-- Solo uso interno backend — nunca exponer en interfaces.
CREATE PROCEDURE sp_usuarios_obtener_correo_real(IN p_id INT UNSIGNED)
BEGIN
    SELECT id, nombre_completo, correo, activo, organizacion_id
    FROM   usuarios WHERE id = p_id;
END$$

CREATE PROCEDURE sp_usuarios_listar(
    IN p_organizacion_id INT UNSIGNED,
    IN p_solo_activos    TINYINT(1)
)
BEGIN
    SELECT u.id, u.nombre_completo,
           fn_ofuscar_correo(u.correo) AS correo,
           u.activo, u.creado_en, u.ultimo_acceso_en
    FROM   usuarios u
    WHERE  (p_organizacion_id IS NULL OR u.organizacion_id = p_organizacion_id)
      AND  (p_solo_activos    IS NULL OR u.activo          = p_solo_activos)
    ORDER  BY u.nombre_completo;
END$$

CREATE PROCEDURE sp_usuarios_actualizar(
    IN p_id              INT UNSIGNED,
    IN p_nombre_completo VARCHAR(255),
    IN p_correo_nuevo    VARCHAR(255)
)
BEGIN
    IF p_correo_nuevo IS NOT NULL THEN
        IF EXISTS (
            SELECT 1 FROM usuarios
            WHERE  correo = LOWER(TRIM(p_correo_nuevo)) AND id <> p_id
        ) THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'El correo ya está en uso por otro usuario.';
        END IF;
        UPDATE usuarios
        SET    nombre_completo = COALESCE(p_nombre_completo, nombre_completo),
               correo          = LOWER(TRIM(p_correo_nuevo))
        WHERE  id = p_id;
    ELSE
        UPDATE usuarios
        SET    nombre_completo = COALESCE(p_nombre_completo, nombre_completo)
        WHERE  id = p_id;
    END IF;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_usuarios_registrar_acceso(IN p_id INT UNSIGNED)
BEGIN
    UPDATE usuarios SET ultimo_acceso_en = NOW() WHERE id = p_id;
END$$

CREATE PROCEDURE sp_usuarios_cambiar_estado(
    IN p_id INT UNSIGNED, IN p_activo TINYINT(1)
)
BEGIN
    UPDATE usuarios SET activo = p_activo WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_usuarios_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM usuarios WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado.';
    END IF;
END$$

-- Lista usuarios con correo ofuscado y roles concatenados.
-- Útil para la pantalla de gestión de usuarios donde se necesita
-- mostrar datos del usuario y sus roles en una sola consulta.
-- Usa fn_ofuscar_correo para mantener consistencia con el resto
-- de los procedimientos.
CREATE PROCEDURE sp_usuarios_ofuscados(IN p_organizacion_id INT UNSIGNED)
BEGIN
    SELECT
        u.id,
        u.nombre_completo,
        fn_ofuscar_correo(u.correo)                                   AS correo,
        u.activo,
        u.ultimo_acceso_en,
        GROUP_CONCAT(r.nombre ORDER BY r.nombre SEPARATOR ', ')       AS roles
    FROM   usuarios u
    LEFT   JOIN usuarios_roles ur ON ur.usuario_id = u.id
    LEFT   JOIN roles r           ON r.id = ur.rol_id
    WHERE  (p_organizacion_id IS NULL OR u.organizacion_id = p_organizacion_id)
    GROUP  BY u.id, u.nombre_completo, u.correo, u.activo, u.ultimo_acceso_en
    ORDER  BY u.nombre_completo;
END$$


-- ============================================================
-- 07. USUARIOS_ROLES
-- ============================================================

CREATE PROCEDURE sp_usuarios_roles_asignar(
    IN p_usuario_id INT UNSIGNED, IN p_rol_id INT UNSIGNED, IN p_asignado_por INT UNSIGNED
)
BEGIN
    INSERT IGNORE INTO usuarios_roles (usuario_id, rol_id, asignado_por)
    VALUES (p_usuario_id, p_rol_id, p_asignado_por);
END$$

CREATE PROCEDURE sp_usuarios_roles_listar(IN p_usuario_id INT UNSIGNED)
BEGIN
    SELECT r.id, r.nombre, r.descripcion, r.es_sistema,
           ur.asignado_en, ur.asignado_por
    FROM   usuarios_roles ur JOIN roles r ON r.id = ur.rol_id
    WHERE  ur.usuario_id = p_usuario_id ORDER BY r.nombre;
END$$

CREATE PROCEDURE sp_usuarios_roles_tiene_rol(
    IN  p_usuario_id INT UNSIGNED,
    IN  p_rol_nombre VARCHAR(100),
    OUT p_tiene_rol  TINYINT(1)
)
BEGIN
    SELECT COUNT(*) INTO p_tiene_rol
    FROM   usuarios_roles ur JOIN roles r ON r.id = ur.rol_id
    WHERE  ur.usuario_id = p_usuario_id AND r.nombre = p_rol_nombre;
END$$

CREATE PROCEDURE sp_usuarios_roles_revocar(
    IN p_usuario_id INT UNSIGNED, IN p_rol_id INT UNSIGNED
)
BEGIN
    DELETE FROM usuarios_roles WHERE usuario_id = p_usuario_id AND rol_id = p_rol_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Asignación usuario-rol no encontrada.';
    END IF;
END$$


-- ============================================================
-- 08. ENLACES_ACCESO (Magic Links)
-- ============================================================

CREATE PROCEDURE sp_enlaces_acceso_crear(
    IN  p_usuario_id     INT UNSIGNED,
    IN  p_hash_token     VARCHAR(255),
    IN  p_expira_en      DATETIME,
    IN  p_ip_solicitante VARCHAR(50),
    OUT p_nuevo_id       INT UNSIGNED
)
BEGIN
    INSERT INTO enlaces_acceso (usuario_id, hash_token, expira_en, ip_solicitante)
    VALUES (p_usuario_id, p_hash_token, p_expira_en, p_ip_solicitante);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

-- Devuelve correo en texto plano: solo el backend lo consume
-- para autenticación; nunca se expone en interfaces.
CREATE PROCEDURE sp_enlaces_acceso_obtener_por_hash(IN p_hash_token VARCHAR(255))
BEGIN
    SELECT ea.id, ea.usuario_id, ea.hash_token,
           ea.expira_en, ea.usado_en, ea.ip_solicitante, ea.creado_en,
           u.correo, u.activo AS usuario_activo
    FROM   enlaces_acceso ea JOIN usuarios u ON u.id = ea.usuario_id
    WHERE  ea.hash_token = p_hash_token COLLATE utf8mb4_unicode_ci;
END$$

CREATE PROCEDURE sp_enlaces_acceso_marcar_usado(IN p_id INT UNSIGNED)
BEGIN
    UPDATE enlaces_acceso SET usado_en = NOW() WHERE id = p_id AND usado_en IS NULL;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Enlace no encontrado o ya utilizado.';
    END IF;
END$$

CREATE PROCEDURE sp_enlaces_acceso_listar_activos(IN p_usuario_id INT UNSIGNED)
BEGIN
    SELECT id, hash_token, expira_en, ip_solicitante, creado_en
    FROM   enlaces_acceso
    WHERE  usuario_id = p_usuario_id AND usado_en IS NULL AND expira_en > NOW()
    ORDER  BY creado_en DESC;
END$$

CREATE PROCEDURE sp_enlaces_acceso_limpiar(IN p_usuario_id INT UNSIGNED)
BEGIN
    DELETE FROM enlaces_acceso
    WHERE  usuario_id = p_usuario_id AND (usado_en IS NOT NULL OR expira_en <= NOW());
END$$


-- ============================================================
-- 09. SESIONES
-- ============================================================

CREATE PROCEDURE sp_sesiones_crear(
    IN  p_usuario_id        INT UNSIGNED,
    IN  p_hash_token_sesion VARCHAR(255),
    IN  p_ip_address        VARCHAR(50),
    IN  p_agente_usuario    TEXT,
    IN  p_expira_en         DATETIME,
    OUT p_nuevo_id          INT UNSIGNED
)
BEGIN
    INSERT INTO sesiones (usuario_id, hash_token_sesion, ip_address, agente_usuario, expira_en)
    VALUES (p_usuario_id, p_hash_token_sesion, p_ip_address, p_agente_usuario, p_expira_en);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_sesiones_obtener_por_hash(IN p_hash_token_sesion VARCHAR(255))
BEGIN
    SELECT s.id, s.usuario_id, s.hash_token_sesion,
           s.ip_address, s.agente_usuario,
           s.creado_en, s.expira_en, s.ultima_actividad_en, s.revocada,
           u.nombre_completo,
           fn_ofuscar_correo(u.correo) AS correo,
           u.organizacion_id, u.activo
    FROM   sesiones s JOIN usuarios u ON u.id = s.usuario_id
    WHERE  s.hash_token_sesion = p_hash_token_sesion;
END$$

CREATE PROCEDURE sp_sesiones_actualizar_actividad(IN p_id INT UNSIGNED)
BEGIN
    UPDATE sesiones SET ultima_actividad_en = NOW()
    WHERE  id = p_id AND revocada = 0 AND expira_en > NOW();
END$$

CREATE PROCEDURE sp_sesiones_revocar(IN p_id INT UNSIGNED)
BEGIN
    UPDATE sesiones SET revocada = 1 WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Sesión no encontrada.';
    END IF;
END$$

CREATE PROCEDURE sp_sesiones_revocar_todas(IN p_usuario_id INT UNSIGNED)
BEGIN
    UPDATE sesiones SET revocada = 1 WHERE usuario_id = p_usuario_id AND revocada = 0;
END$$

CREATE PROCEDURE sp_sesiones_listar_activas(IN p_usuario_id INT UNSIGNED)
BEGIN
    SELECT id, ip_address, agente_usuario, creado_en, expira_en, ultima_actividad_en
    FROM   sesiones
    WHERE  usuario_id = p_usuario_id AND revocada = 0 AND expira_en > NOW()
    ORDER  BY ultima_actividad_en DESC;
END$$


-- ============================================================
-- 10. TIPOS_RIESGO
-- ============================================================

CREATE PROCEDURE sp_tipos_riesgo_crear(
    IN  p_nombre VARCHAR(150), IN p_descripcion TEXT, OUT p_nuevo_id INT UNSIGNED
)
BEGIN
    INSERT INTO tipos_riesgo (nombre, descripcion) VALUES (p_nombre, p_descripcion);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_tipos_riesgo_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT id, nombre, descripcion, activo FROM tipos_riesgo WHERE id = p_id;
END$$

CREATE PROCEDURE sp_tipos_riesgo_listar(IN p_solo_activos TINYINT(1))
BEGIN
    SELECT id, nombre, descripcion, activo FROM tipos_riesgo
    WHERE  (p_solo_activos IS NULL) OR (activo = p_solo_activos) ORDER BY nombre;
END$$

CREATE PROCEDURE sp_tipos_riesgo_actualizar(
    IN p_id INT UNSIGNED, IN p_nombre VARCHAR(150), IN p_descripcion TEXT
)
BEGIN
    UPDATE tipos_riesgo
    SET    nombre      = COALESCE(p_nombre,      nombre),
           descripcion = COALESCE(p_descripcion, descripcion)
    WHERE  id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tipo de riesgo no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_tipos_riesgo_cambiar_estado(IN p_id INT UNSIGNED, IN p_activo TINYINT(1))
BEGIN
    UPDATE tipos_riesgo SET activo = p_activo WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tipo de riesgo no encontrado.';
    END IF;
END$$


-- ============================================================
-- 11. REPORTES
--
-- CAMBIOS v6:
--   - sp_reportes_crear:   p_tipo_riesgo_id eliminado.
--     Los tipos de riesgo se vinculan con sp_reportes_tipos_*.
--   - sp_reportes_obtener: tipo_riesgo_id eliminado de la
--     proyección; se expone tipos_riesgo como GROUP_CONCAT.
--   - sp_reportes_listar:  filtro p_tipo_riesgo_id migrado a
--     EXISTS sobre reportes_tipos_riesgo.
--   - sp_reportes_validar: p_tipo_riesgo_id eliminado; los
--     tipos se gestionan por separado con sp_reportes_tipos_*.
-- ============================================================

-- Crear reporte anónimo (componente público).
-- organizacion_asignada_id lo resuelve el middleware del
-- query param ?empresa=<id>.
CREATE PROCEDURE sp_reportes_crear(
    IN  p_descripcion              TEXT,
    IN  p_organizacion_asignada_id INT UNSIGNED,
    OUT p_nuevo_id                 INT UNSIGNED
)
BEGIN
    INSERT INTO reportes (descripcion, organizacion_asignada_id)
    VALUES (p_descripcion, p_organizacion_asignada_id);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

-- Obtener reporte por ID (componente privado)
CREATE PROCEDURE sp_reportes_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT
        r.id,
        r.descripcion,
        r.estado,
        r.prioridad,
        r.organizacion_asignada_id,
        o.nombre                     AS organizacion,
        r.validado_por,
        uv.nombre_completo           AS validado_por_nombre,
        fn_ofuscar_correo(uv.correo) AS validado_por_correo,
        r.validado_en,
        r.notas_validacion,
        r.creado_en,
        r.actualizado_en,
        -- Todos los tipos de riesgo asociados al reporte
        tr_agg.tipos_riesgo
    FROM        reportes        r
    LEFT JOIN   organizaciones  o  ON o.id  = r.organizacion_asignada_id
    LEFT JOIN   usuarios        uv ON uv.id = r.validado_por
    LEFT JOIN (
        SELECT   rtr.reporte_id,
                 GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipos_riesgo
        FROM     reportes_tipos_riesgo rtr
        JOIN     tipos_riesgo tr ON tr.id = rtr.tipo_riesgo_id
        GROUP BY rtr.reporte_id
    ) tr_agg ON tr_agg.reporte_id = r.id
    WHERE r.id = p_id;
END$$

-- Listar reportes con filtros
CREATE PROCEDURE sp_reportes_listar(
    IN p_organizacion_id INT UNSIGNED,
    IN p_estado          VARCHAR(50),
    IN p_prioridad       VARCHAR(20),
    IN p_tipo_riesgo_id  INT UNSIGNED,
    IN p_limite          INT,
    IN p_offset          INT
)
BEGIN
    SET p_limite = COALESCE(p_limite, 50);
    SET p_offset = COALESCE(p_offset, 0);

    SELECT r.id, r.descripcion, r.estado, r.prioridad,
           o.nombre  AS organizacion,
           tr_agg.tipos_riesgo,
           r.creado_en, r.validado_en
    FROM   reportes r
    LEFT   JOIN organizaciones  o  ON o.id = r.organizacion_asignada_id
    LEFT   JOIN (
        SELECT   rtr.reporte_id,
                 GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipos_riesgo
        FROM     reportes_tipos_riesgo rtr
        JOIN     tipos_riesgo tr ON tr.id = rtr.tipo_riesgo_id
        GROUP BY rtr.reporte_id
    ) tr_agg ON tr_agg.reporte_id = r.id
    WHERE  (p_organizacion_id IS NULL OR r.organizacion_asignada_id = p_organizacion_id)
      AND  (p_estado          IS NULL OR r.estado                   = p_estado)
      AND  (p_prioridad       IS NULL OR r.prioridad                = p_prioridad)
      AND  (p_tipo_riesgo_id  IS NULL OR EXISTS (
               SELECT 1 FROM reportes_tipos_riesgo rtr2
               WHERE  rtr2.reporte_id    = r.id
                 AND  rtr2.tipo_riesgo_id = p_tipo_riesgo_id
           ))
    ORDER  BY r.creado_en DESC
    LIMIT  p_limite OFFSET p_offset;
END$$

-- Validar reporte (Inspector de Reportes)
-- Los tipos de riesgo se gestionan con sp_reportes_tipos_*.
CREATE PROCEDURE sp_reportes_validar(
    IN p_id               INT UNSIGNED,
    IN p_estado           VARCHAR(50),
    IN p_prioridad        VARCHAR(20),
    IN p_notas_validacion TEXT,
    IN p_validado_por     INT UNSIGNED
)
BEGIN
    IF p_estado NOT IN ('valido', 'invalido') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Estado de validación inválido. Use: valido | invalido.';
    END IF;

    UPDATE reportes
    SET    estado           = p_estado,
           prioridad        = COALESCE(p_prioridad, prioridad),
           notas_validacion = p_notas_validacion,
           validado_por     = p_validado_por,
           validado_en      = NOW()
    WHERE  id = p_id;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reporte no encontrado.';
    END IF;
END$$

-- Actualizar estado del reporte
CREATE PROCEDURE sp_reportes_actualizar_estado(IN p_id INT UNSIGNED, IN p_estado VARCHAR(50))
BEGIN
    UPDATE reportes SET estado = p_estado WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reporte no encontrado.';
    END IF;
END$$

-- Actualizar prioridad del reporte
CREATE PROCEDURE sp_reportes_actualizar_prioridad(IN p_id INT UNSIGNED, IN p_prioridad VARCHAR(20))
BEGIN
    IF p_prioridad NOT IN ('normal', 'alto', 'critico') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Prioridad inválida. Use: normal | alto | critico.';
    END IF;
    UPDATE reportes SET prioridad = p_prioridad WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reporte no encontrado.';
    END IF;
END$$


-- ============================================================
-- 11b. REPORTES_TIPOS_RIESGO
-- Gestión de la relación muchos-a-muchos entre reportes y
-- tipos de riesgo. Se llaman desde el controlador público
-- (al crear el reporte) y desde el inspector (al validar).
-- ============================================================

-- Vincular un tipo de riesgo a un reporte.
-- INSERT IGNORE evita errores si el vínculo ya existe.
CREATE PROCEDURE sp_reportes_tipos_agregar(
    IN p_reporte_id     INT UNSIGNED,
    IN p_tipo_riesgo_id INT UNSIGNED
)
BEGIN
    INSERT IGNORE INTO reportes_tipos_riesgo (reporte_id, tipo_riesgo_id)
    VALUES (p_reporte_id, p_tipo_riesgo_id);
END$$

-- Listar todos los tipos de riesgo de un reporte.
CREATE PROCEDURE sp_reportes_tipos_listar(IN p_reporte_id INT UNSIGNED)
BEGIN
    SELECT tr.id, tr.nombre, tr.descripcion, rtr.asignado_en
    FROM   reportes_tipos_riesgo rtr
    JOIN   tipos_riesgo tr ON tr.id = rtr.tipo_riesgo_id
    WHERE  rtr.reporte_id = p_reporte_id
    ORDER  BY tr.nombre;
END$$

-- Desvincular un tipo de riesgo de un reporte.
CREATE PROCEDURE sp_reportes_tipos_eliminar(
    IN p_reporte_id     INT UNSIGNED,
    IN p_tipo_riesgo_id INT UNSIGNED
)
BEGIN
    DELETE FROM reportes_tipos_riesgo
    WHERE reporte_id = p_reporte_id AND tipo_riesgo_id = p_tipo_riesgo_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Vínculo reporte-tipo_riesgo no encontrado.';
    END IF;
END$$


-- ============================================================
-- 12. EVIDENCIAS_REPORTE
-- ============================================================

CREATE PROCEDURE sp_evidencias_reporte_crear(
    IN  p_reporte_id     INT UNSIGNED,
    IN  p_nombre_archivo VARCHAR(255),
    IN  p_ruta_archivo   TEXT,
    IN  p_tipo_archivo   VARCHAR(50),
    IN  p_tipo_mime      VARCHAR(100),
    IN  p_tamano_bytes   BIGINT UNSIGNED,
    OUT p_nuevo_id       INT UNSIGNED
)
BEGIN
    INSERT INTO evidencias_reporte
           (reporte_id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes)
    VALUES (p_reporte_id, p_nombre_archivo, p_ruta_archivo, p_tipo_archivo, p_tipo_mime, p_tamano_bytes);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_evidencias_reporte_listar(IN p_reporte_id INT UNSIGNED)
BEGIN
    SELECT id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes, subido_en
    FROM   evidencias_reporte WHERE reporte_id = p_reporte_id ORDER BY subido_en;
END$$

CREATE PROCEDURE sp_evidencias_reporte_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT id, reporte_id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes, subido_en
    FROM   evidencias_reporte WHERE id = p_id;
END$$

CREATE PROCEDURE sp_evidencias_reporte_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM evidencias_reporte WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Evidencia no encontrada.';
    END IF;
END$$


-- ============================================================
-- 13. METADATOS_REPORTE
-- ============================================================

CREATE PROCEDURE sp_metadatos_reporte_crear(
    IN p_reporte_id              INT UNSIGNED,
    IN p_hash_ip                 VARCHAR(255),
    IN p_ubicacion_aproximada_ip VARCHAR(255),
    IN p_ubicacion_descripcion   TEXT,
    IN p_navegador               VARCHAR(150),
    IN p_sistema_operativo       VARCHAR(100),
    IN p_agente_usuario          TEXT,
    IN p_latitud                 DECIMAL(10,8),
    IN p_longitud                DECIMAL(11,8),
    IN p_precision_metros        DECIMAL(10,2),
    IN p_fuente_ubicacion        VARCHAR(50),
    IN p_datos_exif              JSON
)
BEGIN
    INSERT INTO metadatos_reporte
           (reporte_id, hash_ip, ubicacion_aproximada_ip,
            ubicacion_descripcion, navegador, sistema_operativo, agente_usuario,
            latitud, longitud, precision_metros, fuente_ubicacion, datos_exif)
    VALUES (p_reporte_id, p_hash_ip, p_ubicacion_aproximada_ip,
            p_ubicacion_descripcion, p_navegador, p_sistema_operativo, p_agente_usuario,
            p_latitud, p_longitud, p_precision_metros, p_fuente_ubicacion, p_datos_exif);
END$$

CREATE PROCEDURE sp_metadatos_reporte_obtener(IN p_reporte_id INT UNSIGNED)
BEGIN
    SELECT id, reporte_id, hash_ip, ubicacion_aproximada_ip,
           navegador, sistema_operativo, agente_usuario,
           latitud, longitud, precision_metros,
           fuente_ubicacion, datos_exif, capturado_en
    FROM   metadatos_reporte WHERE reporte_id = p_reporte_id;
END$$


-- ============================================================
-- 14. CASOS
-- ============================================================

CREATE PROCEDURE sp_casos_crear(
    IN  p_organizacion_id INT UNSIGNED,
    IN  p_titulo          VARCHAR(255),
    IN  p_descripcion     TEXT,
    IN  p_prioridad       VARCHAR(20),
    IN  p_creado_por      INT UNSIGNED,
    OUT p_nuevo_id        INT UNSIGNED
)
BEGIN
    INSERT INTO casos
           (organizacion_id, titulo, descripcion, prioridad, creado_por)
    VALUES (p_organizacion_id, p_titulo, p_descripcion,
            COALESCE(p_prioridad, 'normal'), p_creado_por);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_casos_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT c.id, c.organizacion_id, o.nombre AS organizacion,
           c.titulo, c.descripcion,
           c.prioridad, c.estado,
           c.creado_por, c.creado_en, c.actualizado_en,
           c.cerrado_en, c.cerrado_por,
           -- Todos los tipos de riesgo asociados al caso
           tr_agg.tipos_riesgo
    FROM   casos c
    LEFT   JOIN organizaciones o ON o.id = c.organizacion_id
    LEFT   JOIN (
        SELECT   ctr.caso_id,
                 GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipos_riesgo
        FROM     casos_tipos_riesgo ctr
        JOIN     tipos_riesgo tr ON tr.id = ctr.tipo_riesgo_id
        GROUP BY ctr.caso_id
    ) tr_agg ON tr_agg.caso_id = c.id
    WHERE  c.id = p_id;
END$$

CREATE PROCEDURE sp_casos_listar(
    IN p_organizacion_id INT UNSIGNED,
    IN p_estado          VARCHAR(50),
    IN p_prioridad       VARCHAR(20),
    IN p_tipo_riesgo_id  INT UNSIGNED,
    IN p_limite          INT,
    IN p_offset          INT
)
BEGIN
    SET p_limite = COALESCE(p_limite, 50);
    SET p_offset = COALESCE(p_offset, 0);

    SELECT c.id, c.titulo, c.prioridad, c.estado,
           o.nombre AS organizacion,
           tr_agg.tipos_riesgo,
           c.creado_en, c.cerrado_en
    FROM   casos c
    LEFT   JOIN organizaciones o ON o.id = c.organizacion_id
    LEFT   JOIN (
        SELECT   ctr.caso_id,
                 GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipos_riesgo
        FROM     casos_tipos_riesgo ctr
        JOIN     tipos_riesgo tr ON tr.id = ctr.tipo_riesgo_id
        GROUP BY ctr.caso_id
    ) tr_agg ON tr_agg.caso_id = c.id
    WHERE  (p_organizacion_id IS NULL OR c.organizacion_id = p_organizacion_id)
      AND  (p_estado          IS NULL OR c.estado          = p_estado)
      AND  (p_prioridad       IS NULL OR c.prioridad       = p_prioridad)
      AND  (p_tipo_riesgo_id  IS NULL OR EXISTS (
               SELECT 1 FROM casos_tipos_riesgo ctr2
               WHERE  ctr2.caso_id       = c.id
                 AND  ctr2.tipo_riesgo_id = p_tipo_riesgo_id
           ))
    ORDER  BY c.creado_en DESC LIMIT p_limite OFFSET p_offset;
END$$

CREATE PROCEDURE sp_casos_actualizar(
    IN p_id          INT UNSIGNED,
    IN p_titulo      VARCHAR(255),
    IN p_descripcion TEXT,
    IN p_prioridad   VARCHAR(20)
)
BEGIN
    UPDATE casos
    SET    titulo      = COALESCE(p_titulo,      titulo),
           descripcion = COALESCE(p_descripcion, descripcion),
           prioridad   = COALESCE(p_prioridad,   prioridad)
    WHERE  id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Caso no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_casos_cambiar_estado(
    IN p_id INT UNSIGNED, IN p_estado VARCHAR(50), IN p_cerrado_por INT UNSIGNED
)
BEGIN
    IF p_estado NOT IN ('abierto', 'en_analisis', 'resuelto') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Estado inválido. Use: abierto | en_analisis | resuelto.';
    END IF;
    UPDATE casos
    SET    estado      = p_estado,
           cerrado_en  = IF(p_estado = 'resuelto', NOW(),         NULL),
           cerrado_por = IF(p_estado = 'resuelto', p_cerrado_por, NULL)
    WHERE  id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Caso no encontrado.';
    END IF;
END$$

CREATE PROCEDURE sp_casos_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM casos WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Caso no encontrado.';
    END IF;
END$$


-- ============================================================
-- 14b. CASOS_TIPOS_RIESGO
-- Gestión de la relación muchos-a-muchos entre casos y
-- tipos de riesgo. Se llaman desde el controlador al crear
-- o editar un caso.
-- ============================================================

-- Vincular un tipo de riesgo a un caso.
CREATE PROCEDURE sp_casos_tipos_agregar(
    IN p_caso_id        INT UNSIGNED,
    IN p_tipo_riesgo_id INT UNSIGNED
)
BEGIN
    INSERT IGNORE INTO casos_tipos_riesgo (caso_id, tipo_riesgo_id)
    VALUES (p_caso_id, p_tipo_riesgo_id);
END$$

-- Listar todos los tipos de riesgo de un caso.
CREATE PROCEDURE sp_casos_tipos_listar(IN p_caso_id INT UNSIGNED)
BEGIN
    SELECT tr.id, tr.nombre, tr.descripcion, ctr.asignado_en
    FROM   casos_tipos_riesgo ctr
    JOIN   tipos_riesgo tr ON tr.id = ctr.tipo_riesgo_id
    WHERE  ctr.caso_id = p_caso_id
    ORDER  BY tr.nombre;
END$$

-- Desvincular un tipo de riesgo de un caso.
CREATE PROCEDURE sp_casos_tipos_eliminar(
    IN p_caso_id        INT UNSIGNED,
    IN p_tipo_riesgo_id INT UNSIGNED
)
BEGIN
    DELETE FROM casos_tipos_riesgo
    WHERE caso_id = p_caso_id AND tipo_riesgo_id = p_tipo_riesgo_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Vínculo caso-tipo_riesgo no encontrado.';
    END IF;
END$$


-- ============================================================
-- 15. CASOS_REPORTES
-- ============================================================

CREATE PROCEDURE sp_casos_reportes_agregar(
    IN p_caso_id INT UNSIGNED, IN p_reporte_id INT UNSIGNED, IN p_agregado_por INT UNSIGNED
)
BEGIN
    INSERT IGNORE INTO casos_reportes (caso_id, reporte_id, agregado_por)
    VALUES (p_caso_id, p_reporte_id, p_agregado_por);
END$$

CREATE PROCEDURE sp_casos_reportes_listar(IN p_caso_id INT UNSIGNED)
BEGIN
    SELECT r.id, r.descripcion, r.estado, r.prioridad,
           tr_agg.tipos_riesgo, cr.agregado_en, cr.agregado_por
    FROM   casos_reportes cr
    JOIN   reportes r ON r.id = cr.reporte_id
    LEFT   JOIN (
        SELECT   rtr.reporte_id,
                 GROUP_CONCAT(tr.nombre ORDER BY tr.nombre SEPARATOR ', ') AS tipos_riesgo
        FROM     reportes_tipos_riesgo rtr
        JOIN     tipos_riesgo tr ON tr.id = rtr.tipo_riesgo_id
        GROUP BY rtr.reporte_id
    ) tr_agg ON tr_agg.reporte_id = r.id
    WHERE  cr.caso_id = p_caso_id ORDER BY cr.agregado_en;
END$$

CREATE PROCEDURE sp_casos_reportes_listar_por_reporte(IN p_reporte_id INT UNSIGNED)
BEGIN
    SELECT c.id, c.titulo, c.estado, c.prioridad, cr.agregado_en
    FROM   casos_reportes cr JOIN casos c ON c.id = cr.caso_id
    WHERE  cr.reporte_id = p_reporte_id ORDER BY cr.agregado_en;
END$$

CREATE PROCEDURE sp_casos_reportes_eliminar(IN p_caso_id INT UNSIGNED, IN p_reporte_id INT UNSIGNED)
BEGIN
    DELETE FROM casos_reportes WHERE caso_id = p_caso_id AND reporte_id = p_reporte_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Vínculo caso-reporte no encontrado.';
    END IF;
END$$


-- ============================================================
-- 16. NOTAS_CASO
-- ============================================================

CREATE PROCEDURE sp_notas_caso_crear(
    IN  p_caso_id INT UNSIGNED, IN p_usuario_id INT UNSIGNED,
    IN  p_nota TEXT, OUT p_nuevo_id INT UNSIGNED
)
BEGIN
    INSERT INTO notas_caso (caso_id, usuario_id, nota) VALUES (p_caso_id, p_usuario_id, p_nota);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_notas_caso_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT n.id, n.caso_id, n.usuario_id, u.nombre_completo AS autor,
           n.nota, n.creado_en, n.actualizado_en
    FROM   notas_caso n LEFT JOIN usuarios u ON u.id = n.usuario_id WHERE n.id = p_id;
END$$

CREATE PROCEDURE sp_notas_caso_listar(IN p_caso_id INT UNSIGNED)
BEGIN
    SELECT n.id, n.usuario_id, u.nombre_completo AS autor,
           n.nota, n.creado_en, n.actualizado_en
    FROM   notas_caso n LEFT JOIN usuarios u ON u.id = n.usuario_id
    WHERE  n.caso_id = p_caso_id ORDER BY n.creado_en;
END$$

CREATE PROCEDURE sp_notas_caso_actualizar(IN p_id INT UNSIGNED, IN p_nota TEXT)
BEGIN
    UPDATE notas_caso SET nota = p_nota WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Nota no encontrada.';
    END IF;
END$$

CREATE PROCEDURE sp_notas_caso_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM notas_caso WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Nota no encontrada.';
    END IF;
END$$


-- ============================================================
-- 17. RESOLUCIONES_CASO
-- ============================================================

CREATE PROCEDURE sp_resoluciones_caso_crear(
    IN  p_caso_id           INT UNSIGNED,
    IN  p_resuelto_por      INT UNSIGNED,
    IN  p_descripcion       TEXT,
    IN  p_tipo_intervencion VARCHAR(100),
    OUT p_nuevo_id          INT UNSIGNED
)
BEGIN
    INSERT INTO resoluciones_caso (caso_id, resuelto_por, descripcion, tipo_intervencion)
    VALUES (p_caso_id, p_resuelto_por, p_descripcion, p_tipo_intervencion);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_resoluciones_caso_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT rc.id, rc.caso_id, rc.resuelto_por,
           u.nombre_completo AS resuelto_por_nombre,
           rc.descripcion, rc.tipo_intervencion, rc.resuelto_en
    FROM   resoluciones_caso rc LEFT JOIN usuarios u ON u.id = rc.resuelto_por WHERE rc.id = p_id;
END$$

CREATE PROCEDURE sp_resoluciones_caso_listar(IN p_caso_id INT UNSIGNED)
BEGIN
    SELECT rc.id, rc.resuelto_por, u.nombre_completo AS resuelto_por_nombre,
           rc.descripcion, rc.tipo_intervencion, rc.resuelto_en
    FROM   resoluciones_caso rc LEFT JOIN usuarios u ON u.id = rc.resuelto_por
    WHERE  rc.caso_id = p_caso_id ORDER BY rc.resuelto_en;
END$$

CREATE PROCEDURE sp_resoluciones_caso_actualizar(
    IN p_id INT UNSIGNED, IN p_descripcion TEXT, IN p_tipo_intervencion VARCHAR(100)
)
BEGIN
    UPDATE resoluciones_caso
    SET    descripcion       = COALESCE(p_descripcion,       descripcion),
           tipo_intervencion = COALESCE(p_tipo_intervencion, tipo_intervencion)
    WHERE  id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Resolución no encontrada.';
    END IF;
END$$

CREATE PROCEDURE sp_resoluciones_caso_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM resoluciones_caso WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Resolución no encontrada.';
    END IF;
END$$


-- ============================================================
-- 18. EVIDENCIAS_RESOLUCION
-- ============================================================

CREATE PROCEDURE sp_evidencias_resolucion_crear(
    IN  p_resolucion_id  INT UNSIGNED,
    IN  p_nombre_archivo VARCHAR(255),
    IN  p_ruta_archivo   TEXT,
    IN  p_tipo_archivo   VARCHAR(50),
    IN  p_tipo_mime      VARCHAR(100),
    IN  p_tamano_bytes   BIGINT UNSIGNED,
    OUT p_nuevo_id       INT UNSIGNED
)
BEGIN
    INSERT INTO evidencias_resolucion
           (resolucion_id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes)
    VALUES (p_resolucion_id, p_nombre_archivo, p_ruta_archivo, p_tipo_archivo, p_tipo_mime, p_tamano_bytes);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_evidencias_resolucion_listar(IN p_resolucion_id INT UNSIGNED)
BEGIN
    SELECT id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes, subido_en
    FROM   evidencias_resolucion WHERE resolucion_id = p_resolucion_id ORDER BY subido_en;
END$$

CREATE PROCEDURE sp_evidencias_resolucion_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT id, resolucion_id, nombre_archivo, ruta_archivo, tipo_archivo, tipo_mime, tamano_bytes, subido_en
    FROM   evidencias_resolucion WHERE id = p_id;
END$$

CREATE PROCEDURE sp_evidencias_resolucion_eliminar(IN p_id INT UNSIGNED)
BEGIN
    DELETE FROM evidencias_resolucion WHERE id = p_id;
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Evidencia de resolución no encontrada.';
    END IF;
END$$


-- ============================================================
-- 19. BITACORA_AUDITORIA
-- ============================================================

CREATE PROCEDURE sp_bitacora_auditoria_registrar(
    IN p_usuario_id      INT UNSIGNED,
    IN p_organizacion_id INT UNSIGNED,
    IN p_accion          VARCHAR(150),
    IN p_entidad_tipo    VARCHAR(100),
    IN p_entidad_id      INT UNSIGNED,
    IN p_detalles        JSON,
    IN p_ip_address      VARCHAR(50),
    IN p_agente_usuario  TEXT
)
BEGIN
    INSERT INTO bitacora_auditoria
           (usuario_id, organizacion_id, accion, entidad_tipo, entidad_id,
            detalles, ip_address, agente_usuario)
    VALUES (p_usuario_id, p_organizacion_id, p_accion, p_entidad_tipo, p_entidad_id,
            p_detalles, p_ip_address, p_agente_usuario);
END$$

CREATE PROCEDURE sp_bitacora_auditoria_listar(
    IN p_usuario_id      INT UNSIGNED,
    IN p_organizacion_id INT UNSIGNED,
    IN p_accion          VARCHAR(150),
    IN p_entidad_tipo    VARCHAR(100),
    IN p_entidad_id      INT UNSIGNED,
    IN p_fecha_desde     DATETIME,
    IN p_fecha_hasta     DATETIME,
    IN p_limite          INT,
    IN p_offset          INT
)
BEGIN
    SET p_limite = COALESCE(p_limite, 100);
    SET p_offset = COALESCE(p_offset, 0);

    SELECT ba.id, ba.usuario_id, u.nombre_completo AS usuario,
           ba.organizacion_id, o.nombre AS organizacion,
           ba.accion, ba.entidad_tipo, ba.entidad_id,
           fn_ofuscar_detalles_bitacora(ba.detalles) AS detalles,
           ba.ip_address, ba.agente_usuario, ba.creado_en
    FROM   bitacora_auditoria ba
    LEFT   JOIN usuarios       u ON u.id = ba.usuario_id
    LEFT   JOIN organizaciones o ON o.id = ba.organizacion_id
    WHERE  (p_usuario_id      IS NULL OR ba.usuario_id      = p_usuario_id)
      AND  (p_organizacion_id IS NULL OR ba.organizacion_id = p_organizacion_id)
      AND  (p_accion          IS NULL OR ba.accion          = p_accion)
      AND  (p_entidad_tipo    IS NULL OR ba.entidad_tipo    = p_entidad_tipo)
      AND  (p_entidad_id      IS NULL OR ba.entidad_id      = p_entidad_id)
      AND  (p_fecha_desde     IS NULL OR ba.creado_en      >= p_fecha_desde)
      AND  (p_fecha_hasta     IS NULL OR ba.creado_en      <= p_fecha_hasta)
    ORDER  BY ba.creado_en DESC LIMIT p_limite OFFSET p_offset;
END$$

CREATE PROCEDURE sp_bitacora_auditoria_obtener(IN p_id BIGINT UNSIGNED)
BEGIN
    SELECT ba.id, ba.usuario_id, u.nombre_completo AS usuario,
           ba.organizacion_id, o.nombre AS organizacion,
           ba.accion, ba.entidad_tipo, ba.entidad_id,
           fn_ofuscar_detalles_bitacora(ba.detalles) AS detalles,
           ba.ip_address, ba.agente_usuario, ba.creado_en
    FROM   bitacora_auditoria ba
    LEFT   JOIN usuarios       u ON u.id = ba.usuario_id
    LEFT   JOIN organizaciones o ON o.id = ba.organizacion_id
    WHERE  ba.id = p_id;
END$$


-- ============================================================
-- 20. BITACORA_EXPORTACIONES
-- ============================================================

CREATE PROCEDURE sp_bitacora_exportaciones_registrar(
    IN  p_usuario_id        INT UNSIGNED,
    IN  p_organizacion_id   INT UNSIGNED,
    IN  p_formato           VARCHAR(50),
    IN  p_fecha_desde       DATE,
    IN  p_fecha_hasta       DATE,
    IN  p_filtros_aplicados JSON,
    IN  p_ruta_archivo      TEXT,
    IN  p_expira_en         DATETIME,
    OUT p_nuevo_id          INT UNSIGNED
)
BEGIN
    INSERT INTO bitacora_exportaciones
           (usuario_id, organizacion_id, formato, fecha_desde, fecha_hasta,
            filtros_aplicados, ruta_archivo, expira_en)
    VALUES (p_usuario_id, p_organizacion_id, p_formato, p_fecha_desde, p_fecha_hasta,
            p_filtros_aplicados, p_ruta_archivo, p_expira_en);
    SET p_nuevo_id = LAST_INSERT_ID();
END$$

CREATE PROCEDURE sp_bitacora_exportaciones_listar(
    IN p_usuario_id INT UNSIGNED, IN p_organizacion_id INT UNSIGNED,
    IN p_limite INT, IN p_offset INT
)
BEGIN
    SET p_limite = COALESCE(p_limite, 50);
    SET p_offset = COALESCE(p_offset, 0);

    SELECT be.id, be.usuario_id, u.nombre_completo AS usuario,
           be.organizacion_id, o.nombre AS organizacion,
           be.formato, be.fecha_desde, be.fecha_hasta,
           be.filtros_aplicados, be.ruta_archivo, be.generado_en, be.expira_en
    FROM   bitacora_exportaciones be
    LEFT   JOIN usuarios       u ON u.id = be.usuario_id
    LEFT   JOIN organizaciones o ON o.id = be.organizacion_id
    WHERE  (p_usuario_id      IS NULL OR be.usuario_id      = p_usuario_id)
      AND  (p_organizacion_id IS NULL OR be.organizacion_id = p_organizacion_id)
    ORDER  BY be.generado_en DESC LIMIT p_limite OFFSET p_offset;
END$$

CREATE PROCEDURE sp_bitacora_exportaciones_obtener(IN p_id INT UNSIGNED)
BEGIN
    SELECT be.id, be.usuario_id, u.nombre_completo AS usuario,
           be.organizacion_id, o.nombre AS organizacion,
           be.formato, be.fecha_desde, be.fecha_hasta,
           be.filtros_aplicados, be.ruta_archivo, be.generado_en, be.expira_en
    FROM   bitacora_exportaciones be
    LEFT   JOIN usuarios       u ON u.id = be.usuario_id
    LEFT   JOIN organizaciones o ON o.id = be.organizacion_id
    WHERE  be.id = p_id;
END$$


DELIMITER ;
-- ============================================================
-- FIN DEL ARCHIVO — 73 procedimientos almacenados
--   (70 de v5
--    − 1 sp_organizaciones_obtener_por_subdominio eliminado
--    + 3 sp_reportes_tipos_* nuevos
--    = 72; +1 sp_casos_reportes_listar actualizado = 73)
-- ============================================================
