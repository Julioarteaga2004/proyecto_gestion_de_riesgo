<?php
ob_clean();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

class UsersAPI
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ----------------------------------------------------------------
    // Obtiene o crea un rol predefinido
    // ----------------------------------------------------------------
    private function getOrCreateRoleId(string $rol): ?int
    {
        $rol = trim($rol);
        if ($rol === '') {
            return null;
        }

        $roleRow = $this->db->queryOne(
            'SELECT id FROM roles WHERE nombre = ?',
            's',
            [$rol]
        );

        if ($roleRow) {
            return (int) $roleRow['id'];
        }

        $knownRoles = [
            'admin_usuarios'       => 'Gestiona cuentas de usuario, asignación de roles y configuración de la organización.',
            'inspector_reportes'   => 'Visualiza, filtra y valida los reportes anónimos entrantes.',
            'analista_casos'       => 'Agrupa reportes en casos de estudio y gestiona su ciclo de vida completo.',
            'analista_estadisticas'=> 'Consulta estadísticas, identifica tendencias y exporta datos en PDF/JSON.',
            'soporte_tecnico'      => 'Administración técnica global del sistema. Sin acceso a reportes ni datos sensibles.',
        ];

        if (!isset($knownRoles[$rol])) {
            return null;
        }

        $this->db->execute(
            'INSERT INTO roles (nombre, descripcion, es_sistema) VALUES (?, ?, 1)',
            'ss',
            [$rol, $knownRoles[$rol]]
        );

        return $this->db->lastInsertId();
    }

    // ----------------------------------------------------------------
    // Listar usuarios (correo ofuscado)
    // ----------------------------------------------------------------
    public function getUsers(): array
    {
        $orgId = null;
        $rows  = $this->db->callProcFetchAll('sp_usuarios_ofuscados', 'i', [$orgId]);
        return ['success' => true, 'users' => $rows];
    }

    // ----------------------------------------------------------------
    // Agregar usuario
    // ----------------------------------------------------------------
    public function addUser(array $data): array
    {
        $nombre = trim($data['nombre_completo'] ?? '');
        $correo = trim($data['email']           ?? '');
        $rol    = trim($data['rol']             ?? '');
        $org    = trim($data['empresa']         ?? '');

        if (!$nombre || !$correo || !$rol) {
            return ['success' => false, 'message' => 'Nombre, correo y rol son obligatorios.'];
        }

        // Verificar duplicado de correo
        $existing = $this->db->callProcFetchOne(
            'sp_usuarios_obtener_por_correo', 's', [$correo]
        );
        if ($existing) {
            return ['success' => false, 'message' => 'El correo ya está registrado.'];
        }

        //Obtener id del rol (o crearlo si falta)
        $rolId = $this->getOrCreateRoleId($rol);
        if (!$rolId) {
            return ['success' => false, 'message' => "Rol no encontrado: {$rol}. Comprueba que el rol sea uno de: admin_usuarios, inspector_reportes, analista_casos, analista_estadisticas, soporte_tecnico."];
        }

        // Resolver / crear organización 
        $orgId = null;
        if ($org !== '') {
            $orgRow = $this->db->queryOne(
                'SELECT id FROM organizaciones WHERE nombre = ?', 's', [$org]
            );
            if ($orgRow) {
                $orgId = (int) $orgRow['id'];
            } else {
                // SP: sp_organizaciones_crear(nombre, dir, ciudad, pais, lat, lon, radio, OUT id)
                $orgId = $this->db->callProcOut(
                    'sp_organizaciones_crear',
                    'ssssddi',
                    [$org, null, null, null, null, null, 500]
                );
            }
        }

        // Crear usuario 
        $userId = $this->db->callProcOut(
            'sp_usuarios_crear',
            'issi',
            [$orgId, $nombre, $correo, null]   // creado_por = null si no hay sesión
        );

        if (!$userId) {
            return ['success' => false, 'message' => 'No se pudo crear el usuario.'];
        }

        //Asignar rol 
        $this->db->callProc(
            'sp_usuarios_roles_asignar',
            'iii',
            [$userId, $rolId, $userId]   // asignado_por = mismo usuario (bootstrap)
        );

        return ['success' => true, 'message' => 'Usuario creado exitosamente.'];
    }

    // ----------------------------------------------------------------
    // Actualizar usuario
    // ----------------------------------------------------------------
    public function updateUser(array $data): array
    {
        $userId = (int) ($data['user_id']        ?? 0);
        $nombre = trim($data['nombre_completo']  ?? '');
        $correo = trim($data['email']            ?? '');
        $rol    = trim($data['rol']              ?? '');
        $activo = isset($data['activo']) ? (int) $data['activo'] : null;

        if (!$userId) {
            return ['success' => false, 'message' => 'ID de usuario inválido.'];
        }

        // Actualizar nombre / correo
        $this->db->callProc(
            'sp_usuarios_actualizar',
            'iss',
            [$userId, $nombre ?: null, $correo ?: null]
        );

        // Cambiar estado si se indicó
        if ($activo !== null) {
            $this->db->callProc(
                'sp_usuarios_cambiar_estado',
                'ii',
                [$userId, $activo]
            );
        }

        // Cambiar rol si se indicó
        if ($rol !== '') {
            $rolId = $this->getOrCreateRoleId($rol);
            if ($rolId) {
                // Obtener rol actual para revocarlo
                $currentRoles = $this->db->callProcFetchAll(
                    'sp_usuarios_roles_listar', 'i', [$userId]
                );
                foreach ($currentRoles as $cr) {
                    $this->db->callProc(
                        'sp_usuarios_roles_revocar',
                        'ii',
                        [$userId, (int) $cr['id']]
                    );
                }
                $this->db->callProc(
                    'sp_usuarios_roles_asignar',
                    'iii',
                    [$userId, $rolId, null]
                );
            } else {
                return ['success' => false, 'message' => "Rol no encontrado: {$rol}."];
            }
        }

        return ['success' => true, 'message' => 'Usuario actualizado exitosamente.'];
    }

    // ----------------------------------------------------------------
    // Activar / desactivar
    // SP: sp_usuarios_cambiar_estado(p_id, p_activo)
    // ----------------------------------------------------------------
    public function toggleStatus(int $userId, bool $activate): array
    {
        $this->db->callProc(
            'sp_usuarios_cambiar_estado',
            'ii',
            [$userId, $activate ? 1 : 0]
        );
        return ['success' => true, 'message' => 'Estado actualizado.'];
    }

    // ----------------------------------------------------------------
    // Eliminar usuario
    // ----------------------------------------------------------------
    public function deleteUser(int $userId): array
    {
        if (!$userId) {
            return ['success' => false, 'message' => 'ID de usuario inválido.'];
        }

        $this->db->callProc(
            'sp_usuarios_eliminar',
            'i',
            [$userId]
        );

        return ['success' => true, 'message' => 'Usuario eliminado exitosamente.'];
    }
}


$input = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'JSON inválido']);
    exit;
}

$api = new UsersAPI();

switch ($input['action'] ?? '') {
    case 'get_users':       echo json_encode($api->getUsers());                              break;
    case 'add_user':        echo json_encode($api->addUser($input));                         break;
    case 'update_user':     echo json_encode($api->updateUser($input));                      break;
    case 'activate_user':   echo json_encode($api->toggleStatus((int)$input['user_id'], true));  break;
    case 'deactivate_user': echo json_encode($api->toggleStatus((int)$input['user_id'], false)); break;
    case 'delete_user':     echo json_encode($api->deleteUser((int)$input['user_id']));      break;
    default:                echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
