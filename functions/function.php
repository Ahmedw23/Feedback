<?php

use Core\Response;
use Core\router;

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
function view($path)
{
    return base_path('views/' . $path);
}
function view_partial($path)
{
    return view('partials/' . $path);
}
