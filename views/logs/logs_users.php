<!-- จัดการ Component จาก URL -->
<?php
// รับ URL ปัจจุบันและลบ base_url ออก
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = str_replace(BASE_URL, '', $request_uri);
$request_path = rtrim($request_path, '/');

// ตรวจสอบว่าเป็นเส้นทาง "/logs-books"
if ($request_uri == '/logs-books') {
    include_once 'views/logs/logs.php';
}

if ($request_uri == '/logs-users') {
    include_once 'views/logs/logs.php';
}

// ตรวจสอบว่าเป็นเส้นทาง "/book/{id}"
if (preg_match('#^/logs-users/(\d+)$#', $request_path, $matches)) {
    $_GET['user_id'] = $matches[1];
    include_once 'views/logs/{user_id}/logs.php';
}
?>