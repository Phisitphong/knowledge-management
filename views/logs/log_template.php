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

?>

<script>
    function toggleLogChanges(uniqueId) {
        const allRows = document.querySelectorAll('.log-changes');
        const allButtons = document.querySelectorAll('.toggle-log-btn');
        const allInners = document.querySelectorAll('.log-details-inner');

        const row = document.getElementById('details-' + uniqueId);
        const inner = document.getElementById('inner-' + uniqueId);
        const button = document.querySelector(`button[onclick="toggleLogChanges('${uniqueId}')"]`);
        const icon = document.getElementById('icon-' + uniqueId);
        const text = button.querySelector('span');

        const isOpen = inner.classList.contains('show');

        // ปิดทั้งหมดก่อน
        allInners.forEach(innerEl => innerEl.classList.remove('show'));
        allRows.forEach(rowEl => rowEl.classList.add('hidden'));
        allButtons.forEach(btn => {
            btn.classList.remove('active');
            const icon = btn.querySelector('.toggle-icon');
            const text = btn.querySelector('span');
            if (icon) icon.style.transform = 'rotate(0deg)';
            if (text) text.textContent = 'ดูรายละเอียดการเปลี่ยนแปลง';
        });

        // เปิดแถวที่คลิก
        if (!isOpen) {
            row.classList.remove('hidden');
            setTimeout(() => {
                inner.classList.add('show');
            }, 10);

            button.classList.add('active');
            if (icon) icon.style.transform = 'rotate(180deg)';
            if (text) text.textContent = 'ซ่อนรายละเอียด';
        }
    }

    // ฟังก์ชันสำหรับ redirect เมื่อเปลี่ยนค่าใน select
    function redirectWithCleanQuery() {
        const form = document.getElementById('logFilterForm');
        const params = new URLSearchParams();

        const s = form.querySelector('input[name="s"]').value.trim();
        const action = form.querySelector('select[name="action"]').value.trim();
        const startDate = form.querySelector('input[name="start_date"]').value.trim();
        const endDate = form.querySelector('input[name="end_date"]').value.trim();

        if (s) params.append('s', s);
        if (action) params.append('action', action);
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);

        const queryString = params.toString();
        const newUrl = '/logs-books' + (queryString ? '?' + queryString : '');
        window.location.href = newUrl;
    }

    document.querySelectorAll('.auto-submit').forEach(el => {
        el.addEventListener('change', redirectWithCleanQuery);
    });

    // กรณีต้องการให้ปุ่ม Search ส่งด้วย
    document.getElementById('logFilterForm').addEventListener('submit', function (e) {
        e.preventDefault();
        redirectWithCleanQuery();
    });
</script>