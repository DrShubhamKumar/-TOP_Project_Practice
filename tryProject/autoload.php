<?php

spl_autoload_register(function($class){

    // Replace \ with /
    $class = str_replace('\\', '/', $class);

    // Path for PHPMailer Classes
    $file = __DIR__ . '/vendor/' . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
