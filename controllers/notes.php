<?php

$headingText = "Notes";

$db = new Database();

$notes = $db->query("select * from notes where user_id=1")->fetchAll(PDO::FETCH_ASSOC);

require "views/notes.view.php";
