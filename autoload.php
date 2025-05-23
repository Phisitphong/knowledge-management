<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/config/config.php';

// autoload สำหรับ class (เช่น controller)
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/controllers/',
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
