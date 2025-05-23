<?php

require_once '././assets/config/config.php';
require_once '././assets/config/database.php';
require_once '././controllers/AuthController.php';

$user = new AuthController($db);
$user->logout();

