<?php

namespace Http\Forms;

use Core\ValidationException;
use Core\Validator;

class LoginForm
{

    protected $errors = [];
    public function __construct(public array $attributes){
        if (!Validator::email($attributes['email'])) {
            $this->errors['email'] = 'Email is required and must be a valid email address';
        }
        if (!Validator::string($attributes['password'], 7, 255)) {
            $this->errors['password'] = 'Password is required and must be less than 255 characters';
        }

    }
    public static function validate($attributes)
    {
        $instance =new static($attributes);
        return $instance->failed()? $instance->throw(): $instance;
    }
    public function failed()
    {
       return count($this->errors);
    }
    public function throw()
    {
        ValidationException::throw($this->errors(), $this->attributes);

    }
    public function errors(){
        return $this->errors;
    }
    public function error($field,$error){
        $this->errors[$field]=$error;
        return $this;
    }
}
