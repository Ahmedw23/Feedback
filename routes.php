<?php
use Core\Router;


    $router = new Router();
    $router->get('/', '/index.php');
    $router->get('/about', '/about.php');
    $router->get('/feedbacks', '/feedbacks/index.php')->only('auth'); 
    $router->get('/feedback', '/feedbacks/show.php')->only('auth');
    $router->delete('/feedback', '/feedbacks/destroy.php')->only('auth');
    $router->post('/feedbacks', '/store.php')->only('auth');
    $router->get('/feedback/edit', '/feedbacks/edit.php')->only('auth');
    $router->patch('/feedback', '/feedbacks/update.php')->only('auth');

    $router->get('/register', '/registration/create.php')->only('guest');
    $router->post('/register', '/registration/store.php')->only('guest');

    $router->get('/login', '/sessions/create.php')->only('guest');
    $router->post('/sessions', '/sessions/store.php')->only('guest');
    
    $router->get('/logout', '/sessions/logout.php')->only('auth');
    $router->delete('/logout', '/sessions/destroy.php')->only('auth');
    return $router;
?>