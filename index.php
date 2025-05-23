<?php

ob_start(); // บัฟเฟอร์ output
session_start(); // เปิด session

// โหลดไฟล์ที่จำเป็น
require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/config/config.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/route/routes.php';

// รับ path จาก URL
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// autoload controller (simple version)
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/controllers/' . $class . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$app = new App($routes);
$app->run();


ob_end_flush(); // ส่ง output ออก