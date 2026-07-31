<?php

namespace Core;

class Authenticator
{
    public function attempt($email, $password)
    {
        $user = App::resolve(Database::class)->query('SELECT * FROM users WHERE email =?', [$email])->find();
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->login($user);
                return true;
            }
        }
        return false;
    }
    public function login($user){
        $_SESSION['user'] = [
            'user_id' => $user['id']
        ];
        session_regenerate_id(true);
    }
    
    public function logout(){
        $_SESSION =[];
    session_destroy();
    setcookie('PHPSESSID','', time()-3600);
    
    }
}

