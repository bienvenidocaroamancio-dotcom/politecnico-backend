<?php
/**
 * Configuración Global del Sistema
 */

// Configuración de PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Zona horaria
date_default_timezone_set('America/Santo_Domingo');

// Configuración de sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 si usas HTTPS

// Constantes del sistema
define('APP_NAME', 'Sistema de Calificaciones');
define('APP_VERSION', '2.0.0');
define('TOKEN_EXPIRATION_HOURS', 24);

// Configuración de base de datos (puede ser sobrescrita en database.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'calificaciones_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
?>
