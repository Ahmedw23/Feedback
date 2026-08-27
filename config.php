<?php
return [
    "Database"=>[
        "host"=> $_ENV['DB_HOST'],
        "port"=> "3306",
        "dbname"=> $_ENV['DB_NAME'],
        "charset"=> "utf8mb4",
        'username'=> $_ENV['DB_USER'],
        'password'=> $_ENV['DB_PASS'],
    ]
]

?>