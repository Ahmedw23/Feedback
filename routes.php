<?php
use Core\Router;


    $router = new Router();
    $router->get('/', 'controllers/index.php');
    $router->get('/about', 'controllers/about.php');
    $router->get('/feedbacks', 'controllers/feedbacks/index.php')->only('auth'); 
    $router->get('/feedback', 'controllers/feedbacks/show.php')->only('auth');
    $router->delete('/feedback', 'controllers/feedbacks/destroy.php')->only('auth');
    $router->post('/feedbacks', 'controllers/store.php')->only('auth');
    $router->get('/feedback/edit', 'controllers/feedbacks/edit.php')->only('auth');
    $router->patch('/feedback', 'controllers/feedbacks/update.php')->only('auth');

    $router->get('/register', 'controllers/registration/create.php')->only('guest');
    $router->post('/register', 'controllers/registration/store.php')->only('guest');

    $router->get('/login', 'controllers/sessions/create.php')->only('guest');
    $router->post('/sessions', 'controllers/sessions/store.php')->only('guest');
    
    $router->get('/logout', 'controllers/sessions/logout.php')->only('auth');
    $router->delete('/logout', 'controllers/sessions/destroy.php')->only('auth');
    return $router;
?>