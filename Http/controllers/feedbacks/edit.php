<?php
use Core\App;
use Core\Database;
$currentUserId=$_SESSION['user']['user_id'];
$db = App::resolve("Core\Database");

$feedback = $db->query('SELECT * FROM feedback WHERE id=?',[$_GET['id']])->findOrFail();

authorize($currentUserId== $feedback['user_id']);

 view('feedbacks/edit.view.php',[
    'errors' => ['body'=>''],
    'feedback' => $feedback
]);

