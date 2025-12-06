<?php

// definir o estado para controlar o fluxo da app
define('CONTROL', TRUE);

// dependencias
$routes = require_once('inc/routes.php');
require_once('inc/api_consumer.php');

// definir a route
$route = $_GET['route'] ?? 'home';
if(!in_array($route, $routes)){
    $route = '404';
}

// fluxo de route
switch ($route) {
    case 'home':
        require_once('inc/header.php');
        require_once('layout/home.php');
        require_once('inc/footer.php');
        break;
    case '404';
        require_once('inc/header.php');
        require_once('layout/404.php');
        require_once('inc/footer.php');
        break;
    case 'country';
        require_once('inc/header.php');
        require_once('layout/country.php');
        require_once('inc/footer.php');
        break;
}
?>