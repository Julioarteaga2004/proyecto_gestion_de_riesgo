<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

try {
    $db = Database::getInstance();

    // Verificar conexión
    echo "Conexión a base de datos: OK<br><br>";

    // Verificar usuario administrador
    $stmt = $db->getConnection()->prepare("
        SELECT u.id, u.nombre_completo, u.activo, r.nombre as rol
        FROM usuarios u
        INNER JOIN usuarios_roles ur ON u.id = ur.usuario_id
        INNER JOIN roles r ON ur.rol_id = r.id
        WHERE u.correo = ? AND r.nombre = 'admin_usuarios'
    ");
    $stmt->execute(['dbcesardiaz@gmail.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "Usuario encontrado:<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Nombre: " . $user['nombre_completo'] . "<br>";
        echo "Email: dbcesardiaz@gmail.com<br>";
        echo "Activo: " . ($user['activo'] ? 'Sí' : 'No') . "<br>";
        echo "Rol: " . $user['rol'] . "<br><br>";
    } else {
        echo "Usuario NO encontrado en la base de datos<br><br>";
    }

    // Verificar tabla verification_codes
    $stmt = $db->getConnection()->query("SHOW TABLES LIKE 'verification_codes'");
    $tableExists = $stmt->fetch();

    if ($tableExists) {
        echo "Tabla verification_codes: Existe<br>";
    } else {
        echo "Tabla verification_codes: NO existe<br>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>