<?php

require "functions.php";
require "Database.php";
//require "router.php";

$db = new Database();

$posts = $db->query("select id from posts")->fetchAll(PDO::FETCH_ASSOC);

foreach ($posts as $post) {
    echo "<li>" . $post['id'] . "</li>";
}
