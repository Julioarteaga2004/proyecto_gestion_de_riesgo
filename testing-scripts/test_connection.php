<?php
// Script simple para probar la conexión a la base de datos
echo "Probando conexión a MySQL...\n\n";

try {
    // Configuración de conexión
    $host = 'localhost';
    $db = 'sraro_a6';
    $user = 'root';
    $pass = '';

    echo "Configuración:\n";
    echo "- Host: $host\n";
    echo "- Base de datos: $db\n";
    echo "- Usuario: $user\n";
    echo "- Contraseña: " . (empty($pass) ? '(vacía)' : '****') . "\n\n";

    // Intentar conexión
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ ¡Conexión exitosa!\n\n";

    // Probar una consulta simple
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "📊 Información de la base de datos:\n";
    echo "- Usuarios registrados: " . $result['total'] . "\n";

    // Verificar si existe el usuario administrador
    $stmt = $pdo->prepare("SELECT id, nombre_completo, correo FROM usuarios WHERE correo = ?");
    $stmt->execute(['dbcesardiaz@gmail.com']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        echo "- ✅ Usuario administrador encontrado: " . $admin['nombre_completo'] . " (" . $admin['correo'] . ")\n";
    } else {
        echo "- ❌ Usuario administrador NO encontrado\n";
    }

    // Verificar tablas existentes
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "\n📋 Tablas en la base de datos:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n\n";

    // Diagnóstico adicional
    echo "🔍 Diagnóstico:\n";

    if (strpos($e->getMessage(), 'could not find driver') !== false) {
        echo "- El driver PDO MySQL no está habilitado en PHP\n";
        echo "- Solución: Habilita 'extension=pdo_mysql' en php.ini\n";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "- MySQL no está ejecutándose\n";
        echo "- Solución: Inicia el servicio MySQL en XAMPP\n";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "- Credenciales incorrectas\n";
        echo "- Solución: Verifica usuario/contraseña en Database.php\n";
    } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "- La base de datos '$db' no existe\n";
        echo "- Solución: Crea la base de datos o verifica el nombre\n";
    } else {
        echo "- Error desconocido, revisa la configuración\n";
    }

    echo "\n💡 Pasos para solucionar:\n";
    echo "1. Abre XAMPP Control Panel\n";
    echo "2. Asegúrate de que Apache y MySQL estén ejecutándose\n";
    echo "3. Si usas php.ini, habilita: extension=pdo_mysql\n";
    echo "4. Reinicia Apache después de cambios\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "Fin de la prueba de conexión\n";
?>