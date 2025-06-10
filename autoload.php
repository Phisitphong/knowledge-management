<?php

spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class); // แปลง namespace separator เป็น /
    $paths = [
        __DIR__ . '/',
        __DIR__ . '/controllers/',
        __DIR__ . '/services/',
        __DIR__ . '/models/',
        __DIR__ . '/includes/',
        __DIR__ . '/assets/config/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
