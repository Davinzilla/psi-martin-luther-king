<?php
// public/index.php

session_start();

// 1. Cargar el Autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Forzar salida en UTF-8 en todas las respuestas HTML
header('Content-Type: text/html; charset=utf-8');

// 2. Capturar y limpiar la URL
if (isset($_GET['url'])) {
    $urlStr = $_GET['url'];
} else {
    // Si no se pidió ruta, mostrar login si no hay sesión, o home si ya está logueado
    if (!empty($_SESSION['user'])) {
        $urlStr = 'home/index';
    } else {
        $urlStr = 'login/index';
    }
}

// Si viene con formato mixto (ej. proyecto/comunidades_editar&id=3 o similar), lo limpiamos
$urlStr = str_replace(['?', '&'], '/', $urlStr);

$url = explode('/', rtrim($urlStr, '/'));

$controllerName = "App\\Controllers\\" . ucfirst($url[0]) . "Controller";
$methodName = isset($url[1]) ? $url[1] : 'index';

// 3. Capturar parámetros extras de la URL (Como el ID)
$params = array_slice($url, 2);

// Si los parámetros por barra están vacíos, pero hay algo en $_GET['id'], lo usamos como primer parámetro
if (empty($params) && isset($_GET['id'])) {
    $params[] = $_GET['id'];
}

// Protección simple de rutas: controlar acceso por sesión
$publicControllers = ['login'];
$controllerKey = strtolower($url[0] ?? 'login');
if (!in_array($controllerKey, $publicControllers, true) && empty($_SESSION['user'])) {
    header('Location: ?url=login/index');
    exit;
}

// 4. Enrutador Inteligente a prueba de fallos
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $methodName)) {
        // Ejecutamos el método pasándole los parámetros limpios (como el ID)
        $controller->$methodName(...$params);
    } else {
        echo "Error 404: El método '$methodName' no existe en el controlador '$controllerName'.";
    }
} else {
    echo "Error 404: El controlador '$controllerName' no existe.";
}