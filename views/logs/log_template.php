<?php

$controller = new LogsController($db);

$configs = [
    'logs-users' => [
        'match' => '/logs-users',
        'getLogs' => fn($controller, $params) => $controller->getPaginatedUserLogs(
            $params['page'],
            $params['s'],
            $params['action'],
            $params['status'],
            $params['startDate'],
            $params['endDate']
        ),
        'headerTable' => 'ประวัติการจัดการผู้ใช้',
        'headerChange' => 'การเปลี่ยนแปลงข้อมูลผู้ใช้',
        'details' => ['ชื่อ', 'อีเมล', 'บทบาท', 'สถานะ'],
        'labels' => [
            'username' => 'ชื่อผู้ใช้',
            'email' => 'อีเมล',
            'urole' => 'บทบาท',
            'status' => 'สถานะ',
        ],
    ],
    'logs-books' => [
        'match' => '/logs-books',
        'getLogs' => fn($controller, $params) => $controller->getPaginatedBookLogs(
            $params['page'],
            $params['s'],
            $params['action'],
            $params['status'],
            $params['startDate'],
            $params['endDate']
        ),
        'headerTable' => 'ประวัติการจัดการหนังสือ',
        'headerChange' => 'การเปลี่ยนแปลงข้อมูลหนังสือ',
        'details' => ['จำนวนหน้า', 'หมวดหมู่', 'สังกัด', 'ปีงบประมาณ'],
        'labels' => [
            'book_name' => 'ชื่อหนังสือ',
            'pages' => 'จำนวนหน้า',
            'category' => 'หมวดหมู่',
            'department' => 'สังกัด',
            'fiscal_year' => 'ปีงบประมาณ',
        ],
    ],
    'logs-auth' => [
        'match' => '/logs-auth',
        'getLogs' => fn($controller, $params) => $controller->getPaginatedAuthLogs(
            $params['page'],
            $params['s'],
            $params['action'],
            $params['status']
        ),
        'headerTable' => 'ประวัติการเข้าสู่ระบบ',
        'headerChange' => 'การเปลี่ยนแปลงข้อมูลการเข้าสู่ระบบ',
        'details' => ['IP Address', 'การเข้าสู่ระบบ', 'สถานะ'],
        'labels' => [],
    ],
];

$currentPath = $_SERVER['REQUEST_URI'];

$page = $page ?? ($_GET['page'] ?? 1);

$params = [
    'page' => (int) $page,
    's' => $_GET['s'] ?? null,
    'action' => $_GET['action'] ?? null,
    'status' => $_GET['status'] ?? null,
    'startDate' => $_GET['start_date'] ?? null,
    'endDate' => $_GET['end_date'] ?? null,
];

// ตรวจจับว่าใช้ config ไหน
foreach ($configs as $key => $conf) {
    if (strpos($currentPath, $conf['match']) !== false) {
        $activeConfig = $conf;
        $configKey = $key;
        break;
    }
}

if (!isset($activeConfig)) {
    die("ไม่พบประเภท log ที่ต้องการแสดงผล");
}

// ดึงข้อมูล
$logsData = $activeConfig['getLogs']($controller, $params);

// ถ้าเป็น paginated (เช่น logs-auth)
// $logs = is_array($logsData) && isset($logsData['logs']) ? $logsData['logs'] : $logsData;
$pageData = is_array($logsData) && isset($logsData['logs']) ? $logsData : null;

$headerTable = $activeConfig['headerTable'];
$headerChange = $activeConfig['headerChange'];
$labels = $activeConfig['labels'];
$details = $activeConfig['details'];

include __DIR__ . '/_log_view_' . str_replace('logs-', '', $configKey) . '.php';
