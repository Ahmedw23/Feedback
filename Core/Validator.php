<?php
namespace Core;

class Validator{
    public static function string($data, $min=1, $max= INF){
        $data = trim($data);
        return (strlen($data) >= $min && strlen($data) <= $max);
    }
    public static function email($data){
        $data = trim($data);
        return filter_var($data, FILTER_VALIDATE_EMAIL);
        }
        }
?>