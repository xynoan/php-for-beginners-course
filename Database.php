<?php

require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

class Database {
    private $pdo;

    public function __construct() {
        $dsn = $_ENV["DB_DSN"];
        $this->pdo = new PDO($dsn);
    }

    public function query($query, $params = []) {
        $pdo  = $this->pdo;

        $statement = $pdo->prepare($query);

        $statement->execute($params);

        return $statement;
    }
}