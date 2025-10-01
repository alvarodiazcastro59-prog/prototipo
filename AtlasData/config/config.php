<?php
// config/config.php
// Configuración general de la aplicación

// === CONFIGURACIÓN BASE DE DATOS ===
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'mi_base_de_datos'); // cambia por el nombre real de tu BD
define('DB_USER', 'root');             // cambia por tu usuario
define('DB_PASS', '');                 // cambia por tu contraseña
define('DB_CHARSET', 'utf8mb4');

// === CONFIGURACIÓN APLICACIÓN ===
define('APP_NAME', 'Mi Plataforma Analítica');
define('BASE_URL', 'http://localhost/AtlasData/'); // ajusta si no está en la raíz del servidor

// === RUTAS IMPORTANTES ===
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('ASSETS_URL', BASE_URL . 'assets/');
define('CSS_URL', ASSETS_URL . 'css/');
define('JS_URL', ASSETS_URL . 'js/');
