<?php

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $path);

$controllerName = !empty($parts[0]) ? 'App\\Controllers\\' . ucfirst($parts[0]) . 'Controller' : 'App\\Controllers\\RecipeController';

$method = isset($parts[1]) && $parts[1] !== '' ? $parts[1] : 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method .= 'Post';
}

$controllerShort = !empty($parts[0]) ? strtolower($parts[0]) : 'recipe';
$params = array_slice($parts, 3);

if (!class_exists($controllerName)) {
    error(404, "Controller '$controllerName' not found");
} elseif (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (!method_exists($controller, $method)) {
        error(404, "Method '$method' not found in controller '$controllerName'");
    } elseif (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
        exit;
    }
}
