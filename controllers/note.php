<?php

$headingText = "Note";
$currentUserId = 1;

$db = new Database();

$note = $db->query("select * from notes where id = :id", [
    'id' => $_GET['id']
])->fetch(PDO::FETCH_ASSOC);

if (!$note) {
    abort();
}

if ($note['user_id'] !== $currentUserId) {
    abort(Response::FORBIDDEN, "Access denied");
}

require "views/note.view.php";