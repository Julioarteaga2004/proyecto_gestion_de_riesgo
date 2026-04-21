<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/classes/Database.php';
$db = Database::getInstance();
$role = $db->queryOne('SELECT * FROM roles WHERE nombre = ?', 's', ['admin_usuarios']);
$user = $db->queryOne('SELECT * FROM usuarios WHERE correo = ?', 's', ['dbcesardiaz@gmail.com']);
echo "ROLE admin_usuarios:\n";
var_export($role);
echo "\nUSER dbcesardiaz@gmail.com:\n";
var_export($user);
if ($user) {
    echo "\nUSER ROLES:\n";
    $roles = $db->query('SELECT ur.*, r.nombre FROM usuarios_roles ur JOIN roles r ON ur.rol_id = r.id WHERE ur.usuario_id = ?', 'i', [(int)$user['id']]);
    var_export($roles);
}
echo "\n";
