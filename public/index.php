<?php

use Core\Session;
use Core\ValidationException;
const BASE_PATH = __DIR__ . "/../";
require BASE_PATH . 'functions/function.php';
require_once BASE_PATH. 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->load();
session_start();

require base_path('bootstrap.php');
$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$router = require base_path('routes.php');
try {
$router->route($uri, $method);
}catch (ValidationException $exception){
    Session::flash('errors',$exception->errors);
    Session::flash('old',[
        'email'=> $exception->old['email']
    ]);
    return redirect($_SERVER['HTTP_REFERER']);
}
Session::unflash();
