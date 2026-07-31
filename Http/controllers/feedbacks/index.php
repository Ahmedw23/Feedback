<?php

use Core\Database;
use Core\App;


$db = App::resolve(Database::class);


$feedbacks = $db->query("
    SELECT feedback.*, users.name 
    FROM feedback 
    JOIN users ON feedback.user_id = users.id
")->getAll();

view('feedbacks/index.view.php', [
    'feedbacks' => $feedbacks
]);
