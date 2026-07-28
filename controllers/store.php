<?php

use Core\Response;

if(!isset($_SESSION['user']['user_id'])){
    abort(Response::FORBIDDEN);
}

use Core\App;
use Core\Database;
use Core\Validator;
$db = App::resolve(Database::class);

$name = $email = $body = '';
$errors=[];
if (isset($_POST['send'])) {
    if (!Validator::string($_POST['name'], 1, 200)) {
        $errors['name'] = 'Name of 200 letters is required';
    } else {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    if (!Validator::email($_POST['email'])) {
        $errors['email'] = 'Email is required';
    } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    }

    if (!Validator::string($_POST['body'], 1, 1000)) {
        $errors['body'] = 'Feedback of 10000 letters is required';
    } else {
        $body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    if (empty($errors)) {
        try {
            $stmt_feedback = $db->conn->prepare("INSERT INTO feedback (body,user_id) VALUES (?,?)");
            $stmt_feedback->execute([$body,$_SESSION['user_id']]);
            header("Location: /feedbacks");
            exit;
        } catch (PDOException $e) {
            echo 'Error ' . $e->getMessage();
        }
    }
}
 view('index.view.php',[
    'errors' => $errors
]);

