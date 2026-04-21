<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

class AdminLoginAPI
{
    private Database $db;
    private int      $codeTtlMinutes;
    private int      $sessionHours;

    public function __construct()
    {
        $this->db             = Database::getInstance();
        $this->codeTtlMinutes = (int) env('VERIFY_CODE_TTL_MINUTES', 10);
        $this->sessionHours   = (int) env('SESSION_DURATION_HOURS',  8);
    }

    private function getPrimaryRole(array $roles): string
    {
        $priority = [
            'admin_usuarios',
            'inspector_reportes',
            'analista_casos',
            'analista_estadisticas',
            'soporte_tecnico',
        ];

        $roleNames = array_map(fn($r) => $r['nombre'] ?? '', $roles);

        foreach ($priority as $role) {
            if (in_array($role, $roleNames, true)) {
                return $role;
            }
        }

        return $roleNames[0] ?? 'sin_rol';
    }

    // ----------------------------------------------------------------
    // generar código y enviarlo por correo
    // ----------------------------------------------------------------
    public function sendVerificationCode(string $email): array
    {
        try {
            $user = $this->db->callProcFetchOne(
                'sp_usuarios_obtener_por_correo', 's', [$email]
            );

            if (!$user || !$user['activo']) {
                return ['success' => false, 'message' => 'Email no autorizado para acceso administrativo.'];
            }

            $userId = (int) $user['id'];

            $roles = $this->db->callProcFetchAll('sp_usuarios_roles_listar', 'i', [$userId]);
            if (empty($roles)) {
                return ['success' => false, 'message' => 'El usuario no tiene un rol asignado.'];
            }

            // Limpiar enlaces anteriores expirados o usados del mismo usuario
            $this->db->callProc('sp_enlaces_acceso_limpiar', 'i', [$userId]);

            // Generar código de 6 dígitos y hashear para almacenar
            $plainCode = sprintf('%06d', mt_rand(0, 999999));
            $hashToken = hash('sha256', $plainCode);
            $expiraEn  = date('Y-m-d H:i:s', strtotime("+{$this->codeTtlMinutes} minutes"));
            $ip        = $_SERVER['REMOTE_ADDR'] ?? null;

            // Guardar hash en enlaces_acceso
            $this->db->callProcOut(
                'sp_enlaces_acceso_crear',
                'isss',
                [$userId, $hashToken, $expiraEn, $ip]
            );

            $emailResult = $this->sendEmail($email, $plainCode, $user['nombre_completo']);

            $payload = [
                'success' => true,
                'message' => $emailResult === true
                    ? 'Código enviado exitosamente.'
                    : 'Código generado (email no enviado — modo desarrollo).',
                'user' => [
                    'id'   => $userId,
                    'name' => $user['nombre_completo'],
                    'rol'  => $this->getPrimaryRole($roles),
                ],
            ];

            if ($emailResult !== true && env('APP_DEBUG', 'false') === 'true') {
                $payload['debug_code'] = $emailResult;
            }

            return $payload;

        } catch (Throwable $e) {
            error_log('[AdminLogin] sendCode error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error interno del servidor.'];
        }
    }

    // ----------------------------------------------------------------
    // verificar el código ingresado por el usuario
    // ----------------------------------------------------------------
    public function verifyCode(string $email, string $code): array
    {
        try {
            // Hashear el código recibido para buscarlo
            $hashToken = hash('sha256', $code);

            // SP devuelve: id, usuario_id, hash_token, expira_en, usado_en,
            //              ip_solicitante, creado_en, correo, usuario_activo
            $enlace = $this->db->callProcFetchOne(
                'sp_enlaces_acceso_obtener_por_hash', 's', [$hashToken]
            );

            if (!$enlace) {
                return ['success' => false, 'message' => 'Código inválido o expirado.'];
            }

            if ($enlace['usado_en'] !== null) {
                return ['success' => false, 'message' => 'Este código ya fue utilizado.'];
            }

            if (strtotime($enlace['expira_en']) < time()) {
                return ['success' => false, 'message' => 'El código ha expirado.'];
            }

            // Confirmar que el enlace pertenece al correo solicitante
            if (strtolower($enlace['correo']) !== strtolower($email)) {
                return ['success' => false, 'message' => 'Código inválido.'];
            }

            if (!$enlace['usuario_activo']) {
                return ['success' => false, 'message' => 'Cuenta de usuario inactiva.'];
            }

            // Invalidar el enlace
            $this->db->callProc(
                'sp_enlaces_acceso_marcar_usado', 'i', [(int) $enlace['id']]
            );

            $userId = (int) $enlace['usuario_id'];

            // Crear sesión
            $sessionToken     = bin2hex(random_bytes(32));
            $hashSessionToken = hash('sha256', $sessionToken);
            $sessionExpira    = date('Y-m-d H:i:s', strtotime("+{$this->sessionHours} hours"));
            $ip               = $_SERVER['REMOTE_ADDR']    ?? null;
            $agente           = $_SERVER['HTTP_USER_AGENT'] ?? null;

            $this->db->callProcOut(
                'sp_sesiones_crear',
                'issss',
                [$userId, $hashSessionToken, $ip, $agente, $sessionExpira]
            );

            // Registrar timestamp de último acceso
            $this->db->callProc('sp_usuarios_registrar_acceso', 'i', [$userId]);

            // Rol del usuario para redirigir en el front
            $roles   = $this->db->callProcFetchAll('sp_usuarios_roles_listar', 'i', [$userId]);
            $rolName = $this->getPrimaryRole($roles);

            return [
                'success' => true,
                'message' => 'Código verificado exitosamente.',
                'user'    => [
                    'id'            => $userId,
                    'rol'           => $rolName,
                    // En producción enviar como cookie HttpOnly en lugar de JSON
                    'session_token' => $sessionToken,
                ],
            ];

        } catch (Throwable $e) {
            error_log('[AdminLogin] verifyCode error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error interno del servidor.'];
        }
    }

    // ----------------------------------------------------------------
    // Envío de correo
    // ----------------------------------------------------------------
    private function sendEmail(string $email, string $code, string $name): bool|string
    {
        $appName = env('APP_NAME', 'SRARO');
        $from    = env('MAIL_FROM', 'noreply@sraro.com');
        $subject = "Código de Verificación – {$appName}";
        $message = "Hola {$name},\n\n"
            . "Tu código de acceso es: {$code}\n\n"
            . "Expira en {$this->codeTtlMinutes} minutos.\n\n"
            . "Si no solicitaste este código, ignora este mensaje.\n\n"
            . "Atentamente,\n{$appName}";
        $headers = "From: {$from}\r\nReply-To: {$from}\r\nContent-Type: text/plain; charset=UTF-8\r\n";

        if (mail($email, $subject, $message, $headers)) {
            return true;
        }

        error_log("[{$appName}] ERROR email a {$email}. Código: {$code}");
        return $code; // Solo en desarrollo
    }
}


$api   = new AdminLoginAPI();
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($input['action'])) {
    echo json_encode(['success' => false, 'message' => 'Solicitud inválida.']);
    exit;
}

switch ($input['action']) {
    case 'send_code':
        echo json_encode($api->sendVerificationCode($input['email'] ?? ''));
        break;
    case 'verify_code':
        echo json_encode($api->verifyCode($input['email'] ?? '', $input['code'] ?? ''));
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
