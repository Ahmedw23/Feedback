<?php 
 namespace Core\Middleware;

class Auth{
    public function handle(){
        if(! isset($_SESSION['user']['user_id'])){
            header('location: /');
            exit();
        }
    }
}