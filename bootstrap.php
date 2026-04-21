<?php
/**
 * bootstrap.php
 *
 * Punto de entrada único para:
 *  1. Cargar variables de entorno desde .env
 *  2. Definir constantes de ruta para todo el proyecto
 *
 * Todos los archivos PHP deben incluir este archivo con:
 *   require_once dirname(__DIR__, N) . '/bootstrap.php';
 * donde N es la profundidad desde la raíz del proyecto.
 *
 * Archivos en public/     → dirname(__DIR__, 1) o dirname(__FILE__, 2)
 * Archivos en public/api/ → dirname(__DIR__, 2)
 * Archivos en classes/    → dirname(__DIR__, 1)
 * Archivos en controllers/→ dirname(__DIR__, 1)
 */

// Evitar doble carga
if (defined('APP_ROOT')) {
    return;
}

//1. Raíz del proyecto (donde vive este archivo)
define('APP_ROOT', __DIR__);

//2. Cargar .env
_sraro_load_env(APP_ROOT . '/.env');

//3. Constantes de directorio
define('CLASSES_DIR',    APP_ROOT . '/classes');
define('CONTROLLERS_DIR',APP_ROOT . '/controllers');
define('PUBLIC_DIR',     APP_ROOT . '/public');
define('API_DIR',        PUBLIC_DIR . '/api');
define('ASSETS_DIR',     PUBLIC_DIR . '/assets');
define('UPLOADS_DIR',    APP_ROOT . '/uploads');        // almacenamiento de archivos subidos
define('DB_SCRIPTS_DIR', APP_ROOT . '/db-scripts');
define('DOCS_DIR',       APP_ROOT . '/docs');
define('TESTING_DIR',    APP_ROOT . '/testing-scripts');

//4. Constantes de URL (construidas desde APP_URL del .env)
$_base = rtrim(env('APP_URL', 'http://localhost'), '/');
define('BASE_URL',       $_base);
define('ASSETS_URL',     $_base . '/assets');
define('API_URL',        $_base . '/api');
define('UPLOADS_URL',    $_base . '/uploads');   // Apache debe servir /uploads desde APP_ROOT/uploads

//5. Configuración de PHP según entorno 
if (env('APP_DEBUG', 'false') === 'true') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}


// Funciones de utilidad
/**
 * Devuelve el valor de una variable de entorno.
 *
 * @param string $key     Nombre de la variable
 * @param mixed  $default Valor por defecto si no existe
 * @return mixed
 */
function env(string $key, $default = null)
{
    $value = $_ENV[$key] ?? getenv($key);
    return ($value === false || $value === null) ? $default : $value;
}

/**
 * Parsea un archivo .env línea por línea y lo carga en $_ENV / putenv().
 * No sobreescribe variables ya definidas en el entorno del servidor.
 *
 * @param string $path Ruta absoluta al archivo .env
 */
function _sraro_load_env(string $path): void
{
    if (!file_exists($path)) {
        return; // En producción el entorno puede venir de variables del sistema
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // Ignorar comentarios y líneas vacías
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Solo procesar líneas con '='
        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);

        // Quitar comillas opcionales del valor
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        // Eliminar comentario inline (# texto)
        if (preg_match('/\s+#/', $value)) {
            $value = trim(preg_replace('/\s+#.*$/', '', $value));
        }

        // No sobreescribir si ya está definida en el entorno del sistema
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}
