<?php
const BASE_PATH = __DIR__ ."/../";

require BASE_PATH . 'functions/function.php';
require base_path('core/Response.php');
require_once base_path('config/Database.php') ;
require base_path('core/router.php') ;

// $db = new Database($config['Database'],'ahmed','123456');
// $feedbacks = $db->query("SELECT * FROM feedback")->fetchAll();
// echo"<pre>";
// print_r($feedbacks);
// echo"</pre>";
