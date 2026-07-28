<?php

namespace Core;

class Auth{
    public static function user(){
        if(! isset($_SESSION['user']['user_id'])){
            return null;
        } 
        $db = App::resolve(Database::class);
        $db->query('SELECT * FROM users WHERE id = ?', [$_SESSION['user']['user_id']]);
        return $db->find();
    }
}