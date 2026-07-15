<?php
namespace Core;

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$routes = require base_path('routes.php');
function routeToControllers($uri, $routes) {
    if (array_key_exists($uri, $routes)) {
        require base_path($routes[$uri]);
    } else {
        abort();
    }

}
function abort($code = Response::NOT_FOUND){
    http_response_code($code);
    require base_path("views/{$code}.php");
    die();
}

routeToControllers($uri, $routes);
?>