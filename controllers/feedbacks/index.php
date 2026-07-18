<?php

use Core\Database;
use Core\App;


$db = App::resolve(Database::class);


// $feedbacks = $db->query("SELECT * FROM feedback")->statement->fetchAll();
$feedbacks = $db->query("
    SELECT feedback.*, users.name 
    FROM feedback 
    JOIN users ON feedback.user_id = users.id
")->getAll(); // تأكد أن دالة fetchAll تعمل عندك

view('feedbacks/index.view.php', [
    'feedbacks' => $feedbacks
]);
