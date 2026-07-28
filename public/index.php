<?php
session_start();
const BASE_PATH = __DIR__ . "/../";
require BASE_PATH . 'functions/function.php';
spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $path = base_path("{$class}.php");
    if (file_exists($path)) {
        require $path;
    }
});
require base_path('bootstrap.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];
// require base_path('core/Response.php');
// require_once base_path('config/Database.php');
// require base_path('Core/Router.php');


$router = require base_path('routes.php');
$router->route($uri, $method);
