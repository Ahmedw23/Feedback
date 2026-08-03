<?php

use Core\Session;

session_start();
error_log('BEFORE: ' . json_encode($_SESSION['_flash'] ?? null));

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

$router = require base_path('routes.php');
try {
$router->route($uri, $method);
}catch (\Core\ValidationException $exception){
    Session::flash('errors',$exception->errors);
    Session::flash('old',[
        'email'=> $exception->old['email']
    ]);
    return redirect($_SERVER['HTTP_REFERER']);
}
Session::unflash();
error_log('AFTER unflash: ' . json_encode($_SESSION['_flash'] ?? null));
