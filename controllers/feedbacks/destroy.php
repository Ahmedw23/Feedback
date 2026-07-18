<?php
use Core\App;
use Core\Database;
$currentUserId=8;

// $config = require base_path("config.php");
// $db = new Database($config['Database'], 'ahmed', '123456');
$db = App::resolve(Database::class);
$feedback = $db->query('SELECT * FROM feedback WHERE id=?',[$_GET['id']])->findOrFail();

authorize($currentUserId== $feedback['user_id']);

    $db->query('DELETE FROM feedback WHERE id=?',[$_POST['id']]);
    header("Location: /feedbacks");
    exit;
?>