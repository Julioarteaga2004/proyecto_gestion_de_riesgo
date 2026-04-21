USE sraro_a6;
DELIMITER $$


-- ============================================================
-- FUNCIÓN AUXILIAR: fn_ofuscar_correo
-- ============================================================

CREATE FUNCTION IF NOT EXISTS fn_ofuscar_correo(p_correo VARCHAR(255))
RETURNS VARCHAR(255)
DETERMINISTIC
BEGIN
    DECLARE v_usuario  VARCHAR(255);
    DECLARE v_dominio  VARCHAR(255);
    DECLARE v_pos_at   INT;
    DECLARE v_visible  INT;

    IF p_correo IS NULL THEN RETURN NULL; END IF;

    SET v_pos_at  = LOCATE('@', p_correo);
    SET v_usuario = LEFT(p_correo, v_pos_at - 1);
    SET v_dominio = SUBSTRING(p_correo, v_pos_at);
    SET v_visible = LEAST(2, CHAR_LENGTH(v_usuario));

    RETURN CONCAT(
        LEFT(v_usuario, v_visible),
        REPEAT('*', CHAR_LENGTH(v_usuario) - v_visible),
        v_dominio
    );
END$$


-- ============================================================
-- PROCEDIMIENTO BASE: sp_bitacora_insertar_auto
-- ============================================================

CREATE PROCEDURE IF NOT EXISTS sp_bitacora_insertar_auto(
    IN p_accion       VARCHAR(150),
    IN p_entidad_tipo VARCHAR(100),
    IN p_entidad_id   INT UNSIGNED,
    IN p_detalles     JSON
)
BEGIN
    INSERT INTO bitacora_auditoria
           (usuario_id, organizacion_id, accion,
            entidad_tipo, entidad_id, detalles,
            ip_address, agente_usuario)
    VALUES (@usuario_id, @organizacion_id, p_accion,
            p_entidad_tipo, p_entidad_id, p_detalles,
            @ip_address, @agente_usuario);
END$$


-- ============================================================
-- 01. TRIGGERS — USUARIOS
-- ============================================================

CREATE TRIGGER trg_usuarios_insert
AFTER INSERT ON usuarios FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_usuario', 'usuario', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'nombre_completo', NEW.nombre_completo,
            'correo',          fn_ofuscar_correo(NEW.correo),
            'organizacion_id', NEW.organizacion_id,
            'activo',          NEW.activo
        ))
    );
END$$


CREATE TRIGGER trg_usuarios_update
AFTER UPDATE ON usuarios FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();
    DECLARE v_accion  VARCHAR(150) DEFAULT 'actualizar_usuario';

    IF OLD.nombre_completo <> NEW.nombre_completo THEN
        SET v_antes   = JSON_SET(v_antes,   '$.nombre_completo', OLD.nombre_completo);
        SET v_despues = JSON_SET(v_despues, '$.nombre_completo', NEW.nombre_completo);
    END IF;

    IF OLD.correo <> NEW.correo THEN
        SET v_antes   = JSON_SET(v_antes,   '$.correo', fn_ofuscar_correo(OLD.correo));
        SET v_despues = JSON_SET(v_despues, '$.correo', fn_ofuscar_correo(NEW.correo));
        SET v_accion  = 'cambiar_correo';
    END IF;

    IF OLD.activo <> NEW.activo THEN
        SET v_antes   = JSON_SET(v_antes,   '$.activo', OLD.activo);
        SET v_despues = JSON_SET(v_despues, '$.activo', NEW.activo);
        SET v_accion  = IF(NEW.activo = 0, 'suspender_usuario', 'activar_usuario');
    END IF;

    IF OLD.organizacion_id <> COALESCE(NEW.organizacion_id, 0) OR
       (OLD.organizacion_id IS NULL) <> (NEW.organizacion_id IS NULL)
    THEN
        SET v_antes   = JSON_SET(v_antes,   '$.organizacion_id', OLD.organizacion_id);
        SET v_despues = JSON_SET(v_despues, '$.organizacion_id', NEW.organizacion_id);
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            v_accion, 'usuario', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_usuarios_delete
AFTER DELETE ON usuarios FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_usuario', 'usuario', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'nombre_completo', OLD.nombre_completo,
            'correo',          fn_ofuscar_correo(OLD.correo),
            'organizacion_id', OLD.organizacion_id,
            'activo',          OLD.activo
        ))
    );
END$$


-- ============================================================
-- 02. TRIGGERS — USUARIOS_ROLES
-- ============================================================

CREATE TRIGGER trg_usuarios_roles_insert
AFTER INSERT ON usuarios_roles FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'asignar_rol', 'usuario', NEW.usuario_id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'rol_id', NEW.rol_id, 'asignado_por', NEW.asignado_por, 'asignado_en', NEW.asignado_en
        ))
    );
END$$


CREATE TRIGGER trg_usuarios_roles_delete
AFTER DELETE ON usuarios_roles FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'revocar_rol', 'usuario', OLD.usuario_id,
        JSON_OBJECT('antes', JSON_OBJECT('rol_id', OLD.rol_id, 'asignado_en', OLD.asignado_en))
    );
END$$


-- ============================================================
-- 03. TRIGGERS — ORGANIZACIONES
-- ============================================================

CREATE TRIGGER trg_organizaciones_insert
AFTER INSERT ON organizaciones FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_organizacion', 'organizacion', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'nombre',       NEW.nombre,
            'ciudad',       NEW.ciudad,
            'pais',         NEW.pais,
            'radio_metros', NEW.radio_metros,
            'activa',       NEW.activa
        ))
    );
END$$


CREATE TRIGGER trg_organizaciones_update
AFTER UPDATE ON organizaciones FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();
    DECLARE v_accion  VARCHAR(150) DEFAULT 'actualizar_organizacion';

    IF OLD.nombre <> NEW.nombre THEN
        SET v_antes   = JSON_SET(v_antes,   '$.nombre', OLD.nombre);
        SET v_despues = JSON_SET(v_despues, '$.nombre', NEW.nombre);
    END IF;

    IF OLD.ciudad <> COALESCE(NEW.ciudad, '') OR
       (OLD.ciudad IS NULL) <> (NEW.ciudad IS NULL)
    THEN
        SET v_antes   = JSON_SET(v_antes,   '$.ciudad', OLD.ciudad);
        SET v_despues = JSON_SET(v_despues, '$.ciudad', NEW.ciudad);
    END IF;

    IF OLD.radio_metros <> COALESCE(NEW.radio_metros, 0) OR
       (OLD.radio_metros IS NULL) <> (NEW.radio_metros IS NULL)
    THEN
        SET v_antes   = JSON_SET(v_antes,   '$.radio_metros', OLD.radio_metros);
        SET v_despues = JSON_SET(v_despues, '$.radio_metros', NEW.radio_metros);
    END IF;

    IF OLD.activa <> NEW.activa THEN
        SET v_antes   = JSON_SET(v_antes,   '$.activa', OLD.activa);
        SET v_despues = JSON_SET(v_despues, '$.activa', NEW.activa);
        SET v_accion  = IF(NEW.activa = 0, 'suspender_organizacion', 'activar_organizacion');
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            v_accion, 'organizacion', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_organizaciones_delete
AFTER DELETE ON organizaciones FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_organizacion', 'organizacion', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'nombre',       OLD.nombre,
            'ciudad',       OLD.ciudad,
            'pais',         OLD.pais,
            'radio_metros', OLD.radio_metros
        ))
    );
END$$


-- ============================================================
-- 04. TRIGGERS — REPORTES
-- ============================================================

CREATE TRIGGER trg_reportes_insert
AFTER INSERT ON reportes FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_reporte', 'reporte', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'estado',                   NEW.estado,
            'prioridad',                NEW.prioridad,
            'organizacion_asignada_id', NEW.organizacion_asignada_id
        ))
    );
END$$


CREATE TRIGGER trg_reportes_update
AFTER UPDATE ON reportes FOR EACH ROW
BEGIN
    DECLARE v_accion VARCHAR(150);

    SET v_accion = CASE
        WHEN OLD.estado = 'pending_validation'
         AND NEW.estado IN ('valido', 'invalido')         THEN 'validar_reporte'
        WHEN OLD.estado <> NEW.estado
         AND NEW.estado = 'en_analisis'                   THEN 'reporte_en_analisis'
        WHEN OLD.estado <> NEW.estado
         AND NEW.estado = 'resuelto'                      THEN 'reporte_resuelto'
        WHEN OLD.prioridad <> NEW.prioridad               THEN 'cambiar_prioridad_reporte'
        WHEN OLD.estado <> NEW.estado                     THEN 'cambiar_estado_reporte'
        ELSE NULL
    END;

    IF v_accion IS NOT NULL THEN
        CALL sp_bitacora_insertar_auto(
            v_accion, 'reporte', NEW.id,
            JSON_OBJECT(
                'antes', JSON_OBJECT(
                    'estado',    OLD.estado,
                    'prioridad', OLD.prioridad
                ),
                'despues', JSON_OBJECT(
                    'estado',           NEW.estado,
                    'prioridad',        NEW.prioridad,
                    'notas_validacion', NEW.notas_validacion,
                    'validado_por',     NEW.validado_por
                )
            )
        );
    END IF;
END$$


-- ============================================================
-- 04b. TRIGGERS — REPORTES_TIPOS_RIESGO
-- ============================================================

CREATE TRIGGER trg_reportes_tipos_insert
AFTER INSERT ON reportes_tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'agregar_tipo_reporte', 'reporte', NEW.reporte_id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'tipo_riesgo_id', NEW.tipo_riesgo_id
        ))
    );
END$$


CREATE TRIGGER trg_reportes_tipos_delete
AFTER DELETE ON reportes_tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'quitar_tipo_reporte', 'reporte', OLD.reporte_id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'tipo_riesgo_id', OLD.tipo_riesgo_id
        ))
    );
END$$


-- ============================================================
-- 05. TRIGGERS — CASOS
-- ============================================================

CREATE TRIGGER trg_casos_insert
AFTER INSERT ON casos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_caso', 'caso', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'titulo',          NEW.titulo,
            'prioridad',       NEW.prioridad,
            'estado',          NEW.estado,
            'organizacion_id', NEW.organizacion_id
        ))
    );
END$$


CREATE TRIGGER trg_casos_update
AFTER UPDATE ON casos FOR EACH ROW
BEGIN
    DECLARE v_accion  VARCHAR(150);
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();

    SET v_accion = CASE
        WHEN OLD.estado <> NEW.estado AND NEW.estado = 'resuelto'    THEN 'cerrar_caso'
        WHEN OLD.estado <> NEW.estado AND NEW.estado = 'en_analisis' THEN 'caso_en_analisis'
        WHEN OLD.estado <> NEW.estado                                THEN 'cambiar_estado_caso'
        WHEN OLD.prioridad <> NEW.prioridad                          THEN 'cambiar_prioridad_caso'
        WHEN OLD.titulo <> NEW.titulo
          OR (OLD.descripcion <> COALESCE(NEW.descripcion, '')
              OR (OLD.descripcion IS NULL) <> (NEW.descripcion IS NULL))
                                                                     THEN 'actualizar_caso'
        ELSE NULL
    END;

    IF v_accion IS NOT NULL THEN
        IF OLD.estado <> NEW.estado THEN
            SET v_antes   = JSON_SET(v_antes,   '$.estado', OLD.estado);
            SET v_despues = JSON_SET(v_despues, '$.estado', NEW.estado);
        END IF;
        IF OLD.prioridad <> NEW.prioridad THEN
            SET v_antes   = JSON_SET(v_antes,   '$.prioridad', OLD.prioridad);
            SET v_despues = JSON_SET(v_despues, '$.prioridad', NEW.prioridad);
        END IF;
        IF OLD.titulo <> NEW.titulo THEN
            SET v_antes   = JSON_SET(v_antes,   '$.titulo', OLD.titulo);
            SET v_despues = JSON_SET(v_despues, '$.titulo', NEW.titulo);
        END IF;
        IF NEW.estado = 'resuelto' THEN
            SET v_despues = JSON_SET(v_despues,
                '$.cerrado_por', NEW.cerrado_por,
                '$.cerrado_en',  CAST(NEW.cerrado_en AS CHAR)
            );
        END IF;
        CALL sp_bitacora_insertar_auto(
            v_accion, 'caso', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_casos_delete
AFTER DELETE ON casos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_caso', 'caso', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'titulo', OLD.titulo, 'estado', OLD.estado, 'prioridad', OLD.prioridad
        ))
    );
END$$


-- ============================================================
-- 05b. TRIGGERS — CASOS_TIPOS_RIESGO
-- ============================================================

CREATE TRIGGER trg_casos_tipos_insert
AFTER INSERT ON casos_tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'agregar_tipo_caso', 'caso', NEW.caso_id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'tipo_riesgo_id', NEW.tipo_riesgo_id
        ))
    );
END$$


CREATE TRIGGER trg_casos_tipos_delete
AFTER DELETE ON casos_tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'quitar_tipo_caso', 'caso', OLD.caso_id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'tipo_riesgo_id', OLD.tipo_riesgo_id
        ))
    );
END$$


-- ============================================================
-- 06. TRIGGERS — CASOS_REPORTES
-- ============================================================

CREATE TRIGGER trg_casos_reportes_insert
AFTER INSERT ON casos_reportes FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'vincular_reporte_caso', 'caso', NEW.caso_id,
        JSON_OBJECT('contexto', JSON_OBJECT(
            'caso_id', NEW.caso_id, 'reporte_id', NEW.reporte_id, 'agregado_por', NEW.agregado_por
        ))
    );
END$$


CREATE TRIGGER trg_casos_reportes_delete
AFTER DELETE ON casos_reportes FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'desvincular_reporte_caso', 'caso', OLD.caso_id,
        JSON_OBJECT('antes', JSON_OBJECT('caso_id', OLD.caso_id, 'reporte_id', OLD.reporte_id))
    );
END$$


-- ============================================================
-- 07. TRIGGERS — NOTAS_CASO
-- ============================================================

CREATE TRIGGER trg_notas_caso_insert
AFTER INSERT ON notas_caso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_nota_caso', 'nota_caso', NEW.id,
        JSON_OBJECT('contexto', JSON_OBJECT('caso_id', NEW.caso_id, 'usuario_id', NEW.usuario_id))
    );
END$$


CREATE TRIGGER trg_notas_caso_update
AFTER UPDATE ON notas_caso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'actualizar_nota_caso', 'nota_caso', NEW.id,
        JSON_OBJECT('contexto', JSON_OBJECT('caso_id', NEW.caso_id))
    );
END$$


CREATE TRIGGER trg_notas_caso_delete
AFTER DELETE ON notas_caso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_nota_caso', 'nota_caso', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT('caso_id', OLD.caso_id, 'usuario_id', OLD.usuario_id))
    );
END$$


-- ============================================================
-- 08. TRIGGERS — RESOLUCIONES_CASO
-- ============================================================

CREATE TRIGGER trg_resoluciones_caso_insert
AFTER INSERT ON resoluciones_caso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'registrar_resolucion', 'resolucion_caso', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT(
            'caso_id', NEW.caso_id, 'resuelto_por', NEW.resuelto_por,
            'tipo_intervencion', NEW.tipo_intervencion
        ))
    );
END$$


CREATE TRIGGER trg_resoluciones_caso_update
AFTER UPDATE ON resoluciones_caso FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();

    IF OLD.tipo_intervencion <> COALESCE(NEW.tipo_intervencion, '') OR
       (OLD.tipo_intervencion IS NULL) <> (NEW.tipo_intervencion IS NULL)
    THEN
        SET v_antes   = JSON_SET(v_antes,   '$.tipo_intervencion', OLD.tipo_intervencion);
        SET v_despues = JSON_SET(v_despues, '$.tipo_intervencion', NEW.tipo_intervencion);
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            'actualizar_resolucion', 'resolucion_caso', NEW.id,
            JSON_OBJECT(
                'contexto', JSON_OBJECT('caso_id', NEW.caso_id),
                'antes', v_antes, 'despues', v_despues
            )
        );
    END IF;
END$$


CREATE TRIGGER trg_resoluciones_caso_delete
AFTER DELETE ON resoluciones_caso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_resolucion', 'resolucion_caso', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT(
            'caso_id', OLD.caso_id, 'tipo_intervencion', OLD.tipo_intervencion,
            'resuelto_por', OLD.resuelto_por
        ))
    );
END$$


-- ============================================================
-- 09. TRIGGERS — TIPOS_RIESGO
-- ============================================================

CREATE TRIGGER trg_tipos_riesgo_insert
AFTER INSERT ON tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_tipo_riesgo', 'tipo_riesgo', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT('nombre', NEW.nombre, 'activo', NEW.activo))
    );
END$$


CREATE TRIGGER trg_tipos_riesgo_update
AFTER UPDATE ON tipos_riesgo FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();
    DECLARE v_accion  VARCHAR(150) DEFAULT 'actualizar_tipo_riesgo';

    IF OLD.nombre <> NEW.nombre THEN
        SET v_antes   = JSON_SET(v_antes,   '$.nombre', OLD.nombre);
        SET v_despues = JSON_SET(v_despues, '$.nombre', NEW.nombre);
    END IF;
    IF OLD.activo <> NEW.activo THEN
        SET v_antes   = JSON_SET(v_antes,   '$.activo', OLD.activo);
        SET v_despues = JSON_SET(v_despues, '$.activo', NEW.activo);
        SET v_accion  = IF(NEW.activo = 0, 'desactivar_tipo_riesgo', 'activar_tipo_riesgo');
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            v_accion, 'tipo_riesgo', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_tipos_riesgo_delete
AFTER DELETE ON tipos_riesgo FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_tipo_riesgo', 'tipo_riesgo', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT('nombre', OLD.nombre, 'activo', OLD.activo))
    );
END$$


-- ============================================================
-- 10. TRIGGERS — ROLES
-- ============================================================

CREATE TRIGGER trg_roles_insert
AFTER INSERT ON roles FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_rol', 'rol', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT('nombre', NEW.nombre, 'es_sistema', NEW.es_sistema))
    );
END$$


CREATE TRIGGER trg_roles_update
AFTER UPDATE ON roles FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();

    IF OLD.nombre <> NEW.nombre THEN
        SET v_antes   = JSON_SET(v_antes,   '$.nombre', OLD.nombre);
        SET v_despues = JSON_SET(v_despues, '$.nombre', NEW.nombre);
    END IF;
    IF OLD.descripcion <> COALESCE(NEW.descripcion, '') OR
       (OLD.descripcion IS NULL) <> (NEW.descripcion IS NULL)
    THEN
        SET v_antes   = JSON_SET(v_antes,   '$.descripcion', OLD.descripcion);
        SET v_despues = JSON_SET(v_despues, '$.descripcion', NEW.descripcion);
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            'actualizar_rol', 'rol', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_roles_delete
AFTER DELETE ON roles FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_rol', 'rol', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT('nombre', OLD.nombre, 'es_sistema', OLD.es_sistema))
    );
END$$


-- ============================================================
-- 11. TRIGGERS — ROLES_PERMISOS
-- ============================================================

CREATE TRIGGER trg_roles_permisos_insert
AFTER INSERT ON roles_permisos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'asignar_permiso_rol', 'rol', NEW.rol_id,
        JSON_OBJECT('despues', JSON_OBJECT('rol_id', NEW.rol_id, 'permiso_id', NEW.permiso_id))
    );
END$$


CREATE TRIGGER trg_roles_permisos_delete
AFTER DELETE ON roles_permisos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'revocar_permiso_rol', 'rol', OLD.rol_id,
        JSON_OBJECT('antes', JSON_OBJECT('rol_id', OLD.rol_id, 'permiso_id', OLD.permiso_id))
    );
END$$


-- ============================================================
-- 12. TRIGGERS — PERMISOS
-- ============================================================

CREATE TRIGGER trg_permisos_insert
AFTER INSERT ON permisos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'crear_permiso', 'permiso', NEW.id,
        JSON_OBJECT('despues', JSON_OBJECT('nombre', NEW.nombre, 'modulo', NEW.modulo))
    );
END$$


CREATE TRIGGER trg_permisos_update
AFTER UPDATE ON permisos FOR EACH ROW
BEGIN
    DECLARE v_antes   JSON DEFAULT JSON_OBJECT();
    DECLARE v_despues JSON DEFAULT JSON_OBJECT();

    IF OLD.nombre <> NEW.nombre THEN
        SET v_antes   = JSON_SET(v_antes,   '$.nombre', OLD.nombre);
        SET v_despues = JSON_SET(v_despues, '$.nombre', NEW.nombre);
    END IF;
    IF OLD.modulo <> COALESCE(NEW.modulo, '') OR (OLD.modulo IS NULL) <> (NEW.modulo IS NULL) THEN
        SET v_antes   = JSON_SET(v_antes,   '$.modulo', OLD.modulo);
        SET v_despues = JSON_SET(v_despues, '$.modulo', NEW.modulo);
    END IF;

    IF JSON_LENGTH(v_antes) > 0 THEN
        CALL sp_bitacora_insertar_auto(
            'actualizar_permiso', 'permiso', NEW.id,
            JSON_OBJECT('antes', v_antes, 'despues', v_despues)
        );
    END IF;
END$$


CREATE TRIGGER trg_permisos_delete
AFTER DELETE ON permisos FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'eliminar_permiso', 'permiso', OLD.id,
        JSON_OBJECT('antes', JSON_OBJECT('nombre', OLD.nombre, 'modulo', OLD.modulo))
    );
END$$


-- ============================================================
-- 13. TRIGGERS — CONFIGURACION_SISTEMA
-- ============================================================

CREATE TRIGGER trg_configuracion_sistema_update
AFTER UPDATE ON configuracion_sistema FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'actualizar_configuracion', 'configuracion_sistema', NEW.id,
        JSON_OBJECT(
            'antes',   JSON_OBJECT('clave', OLD.clave, 'valor', OLD.valor),
            'despues', JSON_OBJECT('clave', NEW.clave, 'valor', NEW.valor)
        )
    );
END$$


-- ============================================================
-- 14. TRIGGERS — SESIONES
-- ============================================================

CREATE TRIGGER trg_sesiones_insert
AFTER INSERT ON sesiones FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'inicio_sesion', 'sesion', NEW.id,
        JSON_OBJECT('contexto', JSON_OBJECT(
            'usuario_id', NEW.usuario_id,
            'ip_address', NEW.ip_address,
            'expira_en',  CAST(NEW.expira_en AS CHAR)
        ))
    );
END$$


CREATE TRIGGER trg_sesiones_update
AFTER UPDATE ON sesiones FOR EACH ROW
BEGIN
    IF OLD.revocada = 0 AND NEW.revocada = 1 THEN
        CALL sp_bitacora_insertar_auto(
            'cierre_sesion', 'sesion', NEW.id,
            JSON_OBJECT('contexto', JSON_OBJECT(
                'usuario_id',       NEW.usuario_id,
                'duracion_minutos', TIMESTAMPDIFF(MINUTE, NEW.creado_en, NOW())
            ))
        );
    END IF;
END$$


-- ============================================================
-- 15. TRIGGERS — ENLACES_ACCESO (Magic Links)
-- ============================================================

CREATE TRIGGER trg_enlaces_acceso_insert
AFTER INSERT ON enlaces_acceso FOR EACH ROW
BEGIN
    CALL sp_bitacora_insertar_auto(
        'magic_link_solicitado', 'enlace_acceso', NEW.id,
        JSON_OBJECT('contexto', JSON_OBJECT(
            'usuario_id',     NEW.usuario_id,
            'ip_solicitante', NEW.ip_solicitante,
            'expira_en',      CAST(NEW.expira_en AS CHAR)
        ))
    );
END$$


CREATE TRIGGER trg_enlaces_acceso_update
AFTER UPDATE ON enlaces_acceso FOR EACH ROW
BEGIN
    IF OLD.usado_en IS NULL AND NEW.usado_en IS NOT NULL THEN
        CALL sp_bitacora_insertar_auto(
            'magic_link_usado', 'enlace_acceso', NEW.id,
            JSON_OBJECT('contexto', JSON_OBJECT(
                'usuario_id', NEW.usuario_id,
                'usado_en',   CAST(NEW.usado_en AS CHAR)
            ))
        );
    END IF;
END$$


DELIMITER ;