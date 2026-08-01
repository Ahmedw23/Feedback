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
function redirect($path){
    header("location: {$path}");
        exit();

}
function old($key,$default=''){
    return Core\Session::get('old')[$key] ?? $default;
}