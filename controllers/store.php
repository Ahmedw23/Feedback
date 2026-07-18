<?php

use Core\Database;
use Core\Validator;
// require_once(__DIR__ . '/../config/Database.php');
$config = require base_path('config.php');
$db = new Database($config['Database'], 'ahmed', '123456');
$pdo = $db->conn;
require base_path('core/Validator.php');

$name = $email = $body = '';
// $errors=[];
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
            $pdo->beginTransaction(); // Start a transaction => all queries will be executed or none of them will be executed 
            $stmt_user = $pdo->prepare("INSERT INTO users (name,email) VALUES (?,?)");
            $stmt_user->execute([$name, $email]);

            // Get the ID of the newly inserted user
            $user_id = $pdo->lastInsertId();

            $stmt_feedback = $pdo->prepare("INSERT INTO feedback (body,user_id) VALUES (?,?)");
            $stmt_feedback->execute([$body,$user_id]);

            $pdo->commit(); // Commit the transaction => all queries will be executed
            header("Location: /feedbacks");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack(); // Rollback the transaction => none of the queries will be executed
            echo 'Error ' . $e->getMessage();
        }
    }
}
 view('index.view.php',[
    'errors' => []
]);

// die();