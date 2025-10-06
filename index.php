<?php
// index.php

ob_start();
session_start();

// config & core
require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/config/config.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/autoload.php';


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';


// routes
require_once __DIR__ . '/route/web.php';

// app
$app = new App();
$app->run();

ob_end_flush();