<?php
$currentUserId=10;
$config = require base_path("config.php");
$db = new Database($config['Database'], 'ahmed', '123456');
$feedback = $db->query('SELECT * FROM feedback WHERE id=?',[$_GET['id']])->findOrFail();

authorize($currentUserId== $feedback['user_id']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->query('DELETE FROM feedback WHERE id=?',[$_POST['id']]);
    header("Location: /feedbacks");
    exit;
}
require view('feedbacks/show.view.php');
?>