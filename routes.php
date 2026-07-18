<?php
use Core\Router;


    $router = new Router();
    $router->get('/', 'controllers/index.php');
    $router->get('/about', 'controllers/about.php');
    $router->get('/feedbacks', 'controllers/feedbacks/index.php'); 
    $router->get('/feedback', 'controllers/feedbacks/show.php');
    $router->delete('/feedback', 'controllers/feedbacks/destroy.php');
    $router->post('/feedbacks', 'controllers/store.php');
    $router->get('/feedback/edit', 'controllers/feedbacks/edit.php');
    $router->patch('/feedback', 'controllers/feedbacks/update.php');
    return $router;
?>