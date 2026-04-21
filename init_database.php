<?php
/**
 * init_database.php
 *
 * Inicializa la base de datos aplicando DDL y DML.
 * Ejecutar desde la raíz del proyecto:
 *   php init_database.php
 */
require_once __DIR__ . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

try {
    $db   = Database::getInstance()->getConnection();
    $dbName = env('DB_NAME', 'sraro_a6');

    $db->exec("USE `$dbName`");
    echo "Base de datos seleccionada: $dbName\n";

    
    $schemaFile = DB_SCRIPTS_DIR . '/ddl/schema.sql';
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        foreach (array_filter(array_map('trim', explode(';', $schema))) as $stmt) {
            if (!preg_match('/^--/', $stmt) && $stmt !== '') {
                try { $db->exec($stmt); } catch (PDOException $e) {
                    // Ignorar errores de tabla ya existente
                    if (!str_contains($e->getMessage(), 'already exists')) throw $e;
                }
            }
        }
        echo "DDL aplicado.\n";
    } else {
        echo "ADVERTENCIA: No se encontró $schemaFile\n";
    }

    $sampleFile = DB_SCRIPTS_DIR . '/dml/sample_data.sql';
    if (file_exists($sampleFile)) {
        try { $db->exec(file_get_contents($sampleFile)); echo "Datos de ejemplo insertados.\n"; }
        catch (PDOException $e) { echo "Datos de ejemplo ya existen (ignorado).\n"; }
    }

    
    $adminFile = DB_SCRIPTS_DIR . '/dml/admin_user.sql';
    if (file_exists($adminFile)) {
        $stmt = $db->prepare("SELECT id FROM usuarios WHERE correo = 'dbcesardiaz@gmail.com'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $db->exec(file_get_contents($adminFile));
            echo "Usuario administrador creado.\n";
        } else {
            echo "Usuario administrador ya existe.\n";
        }
    }

    echo "¡Base de datos lista!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
