<?php

use Core\Authenticator;
use Core\Validator;
use Core\APP;
use Core\Database;

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$errors=[];

if (!Validator::string($name, 1, 255)) {
    $errors['name'] = 'Name is required and must be less than 255 characters';
}
if (!Validator::email($email)) {
    $errors['email'] = 'Email is required and must be a valid email address';
}
if (!Validator::string($password, 1, 255)) {
    $errors['password'] = 'Password is required and must be less than 255 characters';
}

if (!empty($errors)){
    view('registration/register.view.php', [
        'errors' => $errors
    ]);
}else{
    $db = App::resolve(Database::class);
    $db->query('SELECT * FROM users WHERE email =?', [$email]);
    $user = $db->find();
    if ($user){
        $errors['email'] = 'Email already exists';
        view('registration/register.view.php', [
            'errors' => $errors
        ]);
    }else{
        $db->query('INSERT INTO users (name, email, password) VALUES (?, ?, ?)', [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $user_id= $db->conn->lastInsertId();
        $_SESSION['user']['user_id'] = $user_id;
        (new Authenticator())->login($user);
        redirect('/');
        }
}