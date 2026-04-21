-- ============================================================
--  SRARO — Funciones de ofuscación
-- ============================================================

USE sraro_a6;
DELIMITER $$


-- ------------------------------------------------------------
-- fn_ofuscar_correo
-- Ofusca una dirección de correo mostrando solo los primeros
-- 2 caracteres del usuario y reemplazando el resto con '*'.
-- Ejemplos:
--   maria.lopez@empresa.com  →  ma**********@empresa.com
--   ab@empresa.com           →  ab@empresa.com
--   a@empresa.com            →  a@empresa.com
--
-- Uso:
--   SELECT fn_ofuscar_correo(correo) FROM usuarios;
-- ------------------------------------------------------------

CREATE FUNCTION fn_ofuscar_correo(p_correo VARCHAR(255))
RETURNS VARCHAR(255)
DETERMINISTIC
BEGIN
    DECLARE v_usuario  VARCHAR(255);
    DECLARE v_dominio  VARCHAR(255);
    DECLARE v_pos_at   INT;
    DECLARE v_visible  INT;

    IF p_correo IS NULL THEN
        RETURN NULL;
    END IF;

    SET v_pos_at  = LOCATE('@', p_correo);
    SET v_usuario = LEFT(p_correo, v_pos_at - 1);
    SET v_dominio = SUBSTRING(p_correo, v_pos_at); -- incluye el @

    -- Mostrar máximo 2 caracteres del usuario, tapar el resto con *
    SET v_visible = LEAST(2, CHAR_LENGTH(v_usuario));

    RETURN CONCAT(
        LEFT(v_usuario, v_visible),
        REPEAT('*', CHAR_LENGTH(v_usuario) - v_visible),
        v_dominio
    );
END$$


-- ------------------------------------------------------------
-- fn_ofuscar_detalles_bitacora
-- Recibe el campo JSON `detalles` de bitacora_auditoria y
-- reemplaza cualquier correo en texto plano que pudiera haber
-- quedado registrado dentro del JSON por su versión ofuscada.
--
-- Rutas JSON que se procesan:
--   $.correo           — registro directo del correo
--   $.antes.correo     — valor anterior en operaciones de edición
--   $.despues.correo   — valor nuevo en operaciones de edición
--   $.contexto.correo  — datos de contexto adicional
-- Uso:
--   SELECT
--     id,
--     accion,
--     entidad_tipo,
--     fn_ofuscar_detalles_bitacora(detalles) AS detalles,
--     creado_en
--   FROM bitacora_auditoria
--   WHERE organizacion_id = ?;
-- ------------------------------------------------------------

CREATE FUNCTION fn_ofuscar_detalles_bitacora(p_detalles JSON)
RETURNS JSON
DETERMINISTIC
BEGIN
    IF p_detalles IS NULL THEN
        RETURN NULL;
    END IF;

    -- Ofusca $.correo en la raíz
    IF JSON_EXTRACT(p_detalles, '$.correo') IS NOT NULL THEN
        SET p_detalles = JSON_REPLACE(
            p_detalles, '$.correo',
            fn_ofuscar_correo(JSON_UNQUOTE(JSON_EXTRACT(p_detalles, '$.correo')))
        );
    END IF;

    -- Ofusca $.antes.correo
    IF JSON_EXTRACT(p_detalles, '$.antes.correo') IS NOT NULL THEN
        SET p_detalles = JSON_REPLACE(
            p_detalles, '$.antes.correo',
            fn_ofuscar_correo(JSON_UNQUOTE(JSON_EXTRACT(p_detalles, '$.antes.correo')))
        );
    END IF;

    -- Ofusca $.despues.correo
    IF JSON_EXTRACT(p_detalles, '$.despues.correo') IS NOT NULL THEN
        SET p_detalles = JSON_REPLACE(
            p_detalles, '$.despues.correo',
            fn_ofuscar_correo(JSON_UNQUOTE(JSON_EXTRACT(p_detalles, '$.despues.correo')))
        );
    END IF;

    -- Ofusca $.contexto.correo
    IF JSON_EXTRACT(p_detalles, '$.contexto.correo') IS NOT NULL THEN
        SET p_detalles = JSON_REPLACE(
            p_detalles, '$.contexto.correo',
            fn_ofuscar_correo(JSON_UNQUOTE(JSON_EXTRACT(p_detalles, '$.contexto.correo')))
        );
    END IF;

    RETURN p_detalles;
END$$

DELIMITER ;
