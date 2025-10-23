<?php
// public/index.php - Front Controller
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';

spl_autoload_register(function($class){
    $paths = [__DIR__ . '/../app/controllers/' . $class . '.php', __DIR__ . '/../app/models/' . $class . '.php'];
    foreach($paths as $path){ if(file_exists($path)) { require_once $path; return; } }
});

// Basic router: /controller/method/param1/param2
$url = $_GET['url'] ?? 'home/index';
$url = trim($url, '/');
$segments = explode('/', $url);
$controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'HomeController';
$method = $segments[1] ?? 'index';
$params = array_slice($segments, 2);

// Protect admin routes
$protectedControllers = ['AdminController','OwnersController','PetsController','AppointmentsController'];
if (in_array($controllerName, $protectedControllers) && empty($_SESSION['user'])) {
    header('Location: /auth/login'); exit;
}

if(class_exists($controllerName)) {
    $controller = new $controllerName;
    if(method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404); echo 'Método no encontrado';
    }
} else {
    http_response_code(404); echo 'Controlador no encontrado';
}
