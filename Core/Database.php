<?php

namespace Core;
use PDO;
class Database
{

    public $conn;
    public $statement;
    public function __construct($config,$username, $password){
    $dsn=("mysql:".http_build_query($config,"",";"));
    $this->conn = new PDO($dsn,$username,$password,[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    public function query($query, $params=[]){
        $this->statement = $this->conn->prepare($query);
        $this->statement->execute($params);
        return $this;
    }
    public function find(){
        return $this->statement->fetch();
    }
    public function getAll(){
        return $this->statement->fetchAll();
    }
    public function findOrFail($code= Response::NOT_FOUND){
        $result = $this->find();
        if(!$result){
            abort($code);
        }
        return $result;
    }
}

?>