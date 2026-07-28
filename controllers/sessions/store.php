<?php

use Core\Validator;
use Core\APP;
use Core\Database;

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$errors=[];

if (!Validator::email($email)) {
    $errors['email'] = 'Email is required and must be a valid email address';
}
if (!Validator::string($password, 1, 255)) {
    $errors['password'] = 'Password is required and must be less than 255 characters';
}

if (!empty($errors)){
    return view('sessions/create.view.php', [
        'errors' => $errors
    ]);
}

    $db = App::resolve(Database::class);
    $db->query('SELECT * FROM users WHERE email =?', [$email]);
    $user = $db->find();
    if($user){
        if(password_verify($password,$user['password'])){
            login($user);
            header('location: /');
            exit();
    }
    $errors['email']="Email or Password are incorrect";
    return view("sessions/create.view.php",[
        'errors'=>$errors
    ]);
    }