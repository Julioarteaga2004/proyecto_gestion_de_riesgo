-- Script para insertar usuario administrador
-- Ejecutar después de crear las tablas y roles
use sraro_a6;
-- Insertar usuario administrador
INSERT INTO usuarios (organizacion_id, nombre_completo, correo) VALUES
(NULL, 'César Díaz', 'dbcesardiaz@gmail.com');

-- Asignar rol de administrador (rol_id = 1 para admin_usuarios)
INSERT INTO usuarios_roles (usuario_id, rol_id, asignado_por) VALUES
(LAST_INSERT_ID(), 1, LAST_INSERT_ID());