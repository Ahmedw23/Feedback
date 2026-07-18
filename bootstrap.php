<?php
use Core\App;
use Core\Database;
use Core\Container;

$container = new Container();
$container->binding(Database::class, function () {
    $config = require base_path("config.php");
    return new Database($config['Database'], 'ahmed', '123456');
});
App::set_container($container);
