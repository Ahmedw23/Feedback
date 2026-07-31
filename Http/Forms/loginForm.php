<?php

namespace Http\Forms;

use Core\Validator;

class LoginForm
{

    protected $errors = [];
    public function validate($email, $password)
    {

        if (!Validator::email($email)) {
            $this->errors['email'] = 'Email is required and must be a valid email address';
        }
        if (!Validator::string($password, 1, 255)) {
            $this->errors['password'] = 'Password is required and must be less than 255 characters';
        }
        return empty($this->errors);
    }
    public function errors(){
        return $this->errors;
    }
    public function error($field,$error){
        $this->errors[$field]=$error;
    }
}
