<?php

use Core\Response;

function urlIs($value)
{
    return $_SERVER['REQUEST_URI'] === $value;
}
function authorize($condition, $status = Response::FORBIDDEN)
{
    if (!$condition) {
        abort($status);
    }
}
function login($user){
    $_SESSION['user'] = [
        'user_id' => $user['id']
    ];
    session_regenerate_id(true);
}
function logout(){
    $_SESSION =[];
session_destroy();
setcookie('PHPSESSID','', time()-3600);

}
function abort($status = Response::NOT_FOUND)
{
    http_response_code($status);
        require base_path("views/{$status}.php");
    die();

    exit;
}
function base_path($path)
{
    return BASE_PATH . $path;
}
function view($path, $attributes = [])
{
    extract($attributes);
    require base_path('views/' . $path);
}
function view_partial($path)
{
    require base_path('views/partials/' . $path);
}
