<?php
/**
 * logout.php
 * 
 * Limpia la sesión del usuario y redirige a login.php
 */

// Iniciar sesión si existe
session_start();

// Limpiar variables de sesión
session_destroy();

// Establecer header para limpiar cache
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

// Redirigir a login
header('Location: login.php');
exit;
?>
