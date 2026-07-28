<?php
use Core\App;
use Core\Database;
use Core\Validator;
$currentUserId=$_SESSION['user']['user_id'];

$db = App::resolve(Database::class);
$feedback = $db->query('SELECT * FROM feedback WHERE id=?',[$_POST['id']])->findOrFail();

authorize($currentUserId== $feedback['user_id']);
$errors =[];
if (!Validator::string($_POST['body'], 1, 1000)) {
    $errors['body'] = 'Feedback of 10000 letters is required';
}
if (count($errors)){
    return view('feedbacks/edit.view.php',[
        'errors'=> $errors
    ]);
}

    $db->query('UPDATE feedback SET body=? WHERE id=?',[$_POST['body'],$_POST['id']]);
    header("Location: /feedback?id={$feedback['id']}");
    exit;
?>