<?php
// Carrega configurações
require_once '../config/constants.php';
require_once '../config/database.php';
require_once '../config/router.php';

// Autoloader simples
spl_autoload_register(function($className) {
    $file = '../app/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Obtém método e URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Roteia a requisição
$route = Router::route($method, $uri);

if (is_array($route)) {
    $handler = $route['handler'];
    $params = $route['params'];
} else {
    $handler = $route;
    $params = [];
}

// Separa controller e método
list($controllerName, $methodName) = explode('@', $handler);

// Carrega o controller
$controllerFile = "../app/controllers/{$controllerName}.php";
if (!file_exists($controllerFile)) {
    die("Controller não encontrado: {$controllerName}");
}

require_once $controllerFile;

// Instancia o controller
$controller = new $controllerName();

// Chama o método com parâmetros
call_user_func_array([$controller, $methodName], array_values($params));