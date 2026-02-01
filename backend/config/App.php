<?php

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../config/',
        __DIR__ . '/../model/',
        __DIR__ . '/../controller/',
        __DIR__ . '/../middleware/',
        __DIR__ . '/../service/',
        __DIR__ . '/../utils/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
