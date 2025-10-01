<?php
session_start();

// Habilitar errores (temporal para debug)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definir la raíz del proyecto
define('ROOT_PATH', dirname(__DIR__));

// Autoload de clases
spl_autoload_register(function ($class) {
    $directories = [
        ROOT_PATH . '/controllers/',
        ROOT_PATH . '/models/',
        ROOT_PATH . '/config/'
    ];
    
    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});


// ==============================
// RUTEO BÁSICO
// ==============================
$controller = $_GET['controller'] ?? 'Auth';
$action     = $_GET['action'] ?? 'login';

$controllerClass = $controller . 'Controller';

if (class_exists($controllerClass)) {
    $ctrl = new $controllerClass();
    if (method_exists($ctrl, $action)) {
        $ctrl->$action();
    } else {
        http_response_code(404);
        die("Acción '$action' no encontrada en $controllerClass.");
    }
} else {
    http_response_code(404);
    die("Controlador '$controllerClass' no encontrado.");
}