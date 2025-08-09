<?php

require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require "functions.php";
//require "router.php";

class Database {
    public function query() {
        $dsn = $_ENV["DB_DSN"];
        $pdo = new PDO($dsn);

        $statement = $pdo->prepare("select * from posts");

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}

$db = new Database();

$posts = $db->query();

foreach ($posts as $post) {
    echo "<li>" . $post['title'] . "</li>";
}
