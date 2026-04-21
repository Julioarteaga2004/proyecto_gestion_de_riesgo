<?php
// Script de prueba para agregar un usuario con logging detallado
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$data = [
    'action' => 'add_user',
    'nombre_completo' => 'Usuario Test',
    'email' => 'test2@example.com',
    'rol' => 'inspector_reportes',
    'empresa' => 'Empresa Test'
];

$api = new UsersAPI();
$result = $api->addUser($data);

echo "Resultado: " . json_encode($result, JSON_PRETTY_PRINT) . PHP_EOL;

class UsersAPI {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function addUser($data) {
        try {
            // Log de datos recibidos
            error_log("Datos recibidos para crear usuario: " . json_encode($data));

            // Verificar si el email ya existe
            $stmt = $this->db->getConnection()->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                error_log("Email ya existe: " . $data['email']);
                return [
                    'success' => false,
                    'message' => 'El email ya está registrado'
                ];
            }

            // Obtener ID del rol
            $stmt = $this->db->getConnection()->prepare("SELECT id FROM roles WHERE nombre = ?");
            $stmt->execute([$data['rol']]);
            $role = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$role) {
                error_log("Rol no encontrado: " . $data['rol']);
                return [
                    'success' => false,
                    'message' => 'Rol no encontrado: ' . $data['rol']
                ];
            }

            error_log("Rol encontrado: " . json_encode($role));

            // Insertar usuario
            $stmt = $this->db->getConnection()->prepare("
                INSERT INTO usuarios (nombre_completo, correo, organizacion_id, activo, creado_en)
                VALUES (?, ?, ?, 1, NOW())
            ");

            $organizacionId = null;
            if (!empty($data['empresa'])) {
                // Buscar o crear organización
                $stmtOrg = $this->db->getConnection()->prepare("SELECT id FROM organizaciones WHERE nombre = ?");
                $stmtOrg->execute([$data['empresa']]);
                $org = $stmtOrg->fetch(PDO::FETCH_ASSOC);

                if ($org) {
                    $organizacionId = $org['id'];
                    error_log("Organización existente encontrada: " . $org['id']);
                } else {
                    // Crear nueva organización
                    $stmtNewOrg = $this->db->getConnection()->prepare("
                        INSERT INTO organizaciones (nombre, activa, creado_en)
                        VALUES (?, 1, NOW())
                    ");
                    $stmtNewOrg->execute([$data['empresa']]);
                    $organizacionId = $this->db->getConnection()->lastInsertId();
                    error_log("Nueva organización creada: " . $organizacionId);
                }
            }

            error_log("Insertando usuario con datos: nombre=" . $data['nombre_completo'] . ", email=" . $data['email'] . ", org_id=" . $organizacionId);
            $stmt->execute([$data['nombre_completo'], $data['email'], $organizacionId]);
            $userId = $this->db->getConnection()->lastInsertId();
            error_log("Usuario insertado con ID: " . $userId);

            // Asignar rol
            $stmtRole = $this->db->getConnection()->prepare("
                INSERT INTO usuarios_roles (usuario_id, rol_id, asignado_en, activo)
                VALUES (?, ?, NOW(), 1)
            ");
            $stmtRole->execute([$userId, $role['id']]);
            error_log("Rol asignado exitosamente");

            return [
                'success' => true,
                'message' => 'Usuario creado exitosamente'
            ];

        } catch (Exception $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return [
                'success' => false,
                'message' => 'Error al crear usuario: ' . $e->getMessage()
            ];
        }
    }
}
?>