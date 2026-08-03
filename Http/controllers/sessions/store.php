<?php

use Core\Authenticator;
use Http\Forms\loginForm;


$form =LoginForm::validate($attributes=[
    'email'=> $_POST['email'],
    'password'=> $_POST['password']
]);

$signed = (new Authenticator())->attempt($attributes['email'], $attributes['password']);
if (!$signed) {
    $form->error('email', 'No matching account found for that email address')->throw();
    return redirect('/login');
}
redirect('/');



