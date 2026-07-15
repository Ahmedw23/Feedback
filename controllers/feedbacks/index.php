<?php
// require_once __DIR__ . "/../config/Database.php";
// $config = require  __DIR__."/../config.php";
$config = require  base_path("config.php");
$db = new Database($config['Database'], 'ahmed', '123456');
$feedbacks = $db->query("SELECT * FROM feedback")->statement->fetchAll();
// $user_name =$db->query("SELECT name FROM users WHERE id =?",[1])->fetch();
// echo"<pre>";
// print_r($user_name);
// echo"</pre>";
// echo"<pre>";
// print_r($feedbacks);
// echo"</pre>";
require view('feedbacks/index.view.php');
