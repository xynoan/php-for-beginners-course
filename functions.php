<?php

function dd($value) {
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function abort($code = 404, $message = '404 not found') {
    http_response_code($code);
    echo $message;
    die();
}