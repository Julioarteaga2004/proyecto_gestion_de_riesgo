-- Insertar organizaciones de ejemplo
use sraro_a6;

INSERT INTO organizaciones (nombre, direccion, ciudad, pais, latitud, longitud, radio_metros) VALUES
('Empresa ABC', 'Calle Principal 123', 'Ciudad A', 'País X', 40.7128, -74.0060, 1000),
('Empresa XYZ', 'Avenida Central 456', 'Ciudad B', 'País Y', 34.0522, -118.2437, 1500);

-- Insertar usuarios de ejemplo
INSERT INTO usuarios (organizacion_id, nombre_completo, correo) VALUES
(1, 'Juan Pérez', 'juan.perez@empresaabc.com'),
(2, 'María García', 'maria.garcia@empresaxyz.com');

-- Asignar roles
INSERT INTO usuarios_roles (usuario_id, rol_id, asignado_por) VALUES
(1, 2, 1), -- Juan como inspector
(2, 3, 2); -- María como analista de casos

