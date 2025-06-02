<?php

$controller = new logsController($db);

// กำหนดค่าพารามิเตอร์ที่เกี่ยวข้องกับการค้นหา
$search = $_GET['s'] ?? null;

$currentPath = $_SERVER['REQUEST_URI'];

// ตรวจจับ action สำหรับ logs-books
if (strpos($currentPath, "/logs-books/create") !== false) {
    $action = 'create';
} elseif (strpos($currentPath, "/logs-books/update") !== false) {
    $action = 'update';
} elseif (strpos($currentPath, "/logs-books/delete") !== false) {
    $action = 'delete';
}

$action = $detectedAction ?? null; // เช่น create/update/delete ที่คุณ detect จาก URL
// สร้าง config สำหรับแต่ละ log
$configs = [
    'logs-users' => [
        'match' => '/logs-users',
        'getLogs' => fn() => $controller->getLogs(), // ไม่ใช้ $search และ $action
        'headerTable' => 'ประวัติการจัดการบัญชีผู้ดูแลระบบ',
        'headerChange' => 'การเปลี่ยนแปลงข้อมูลบัญชีผู้ดูแลระบบ',
        'details' => ['ประเภทบัญชี', 'สร้างบัญชีเมื่อวันที่', 'เวลา'],
        'labels' => [
            'urole' => 'ประเภทบัญชี',
            'username' => 'ชื่อผู้ใช้',
            'password' => 'รหัสผ่าน',
            'title' => 'ชั้นยศ',
            'firstname' => 'ชื่อจริง',
            'lastname' => 'นามสกุล',
        ]
    ],
    'logs-books' => [
        'match' => '/logs-books',
        'getLogs' => fn() => $controller->getFilteredBookLogs($search, $action),
        'headerTable' => 'ประวัติการจัดการหนังสือ',
        'headerChange' => 'การเปลี่ยนแปลงข้อมูลหนังสือ',
        'details' => ['จำนวนหน้า', 'หมวดหมู่', 'สังกัด', 'ปีงบประมาณ'],
        'labels' => [
            'book_name' => 'ชื่อหนังสือ',
            'pages' => 'จำนวนหน้า',
            'category' => 'หมวดหมู่',
            'department' => 'สังกัด',
            'fiscal_year' => 'ปีงบประมาณ',
        ]
    ]
];

// ตรวจสอบว่าอยู่หน้าไหน
foreach ($configs as $key => $conf) {
    if (strpos($currentPath, $conf['match']) !== false) {
        $activeConfig = $conf;
        break;
    }
}

// fallback ถ้าไม่เจอ match
if (!isset($activeConfig)) {
    $activeConfig = $configs['logs-users'];
}

// ดึงข้อมูล log ตาม config
$displayLog = ($activeConfig['getLogs'])();

// แสดงค่าหัวตารางและข้อมูลอื่น ๆ
$headerTable = $activeConfig['headerTable'];
$headerChange = $activeConfig['headerChange'];
$detail_01 = $activeConfig['details'][0] ?? '-';
$detail_02 = $activeConfig['details'][1] ?? '-';
$detail_03 = $activeConfig['details'][2] ?? '-';
$detail_04 = $activeConfig['details'][3] ?? null;
$keyLabels = $activeConfig['labels'];

?>

<!-- <style>
    :root {
        --primary: #3367d6;
        --primary-light: #e8f0fe;
        --accent: #1a73e8;
        --grey-100: #f8f9fa;
        --grey-200: #e9ecef;
        --grey-300: #e5e5e5;
        --grey-400: #ced4da;
        --grey-500: #adb5bd;
        --grey-600: #6c757d;
        --grey-700: #495057;
        --grey-800: #343a40;
        --success: #2e7d32;
        --warning: #ed6c02;
        --error: #d32f2f;
        --radius: 8px;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        --shadow-md: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .log-container {
        width: 100%;
        margin: 0 auto;
    }

    .log-header {
        margin-bottom: 32px;
    }

    .log-title {
        font-size: 28px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .log-subtitle {
        font-size: 16px;
        color: #666666;
        font-weight: 400;
    }

    .filters {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-label {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a1a;
    }

    .filter-select,
    .filter-input {
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        background: #ffffff;
        color: #1a1a1a;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .filter-select:focus,
    .filter-input:focus {
        border-color: #3b82f6;
    }

    .log-table {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .log-table th {
        background: #f9fafb;
        padding: 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #374151;
        border-bottom: 1px solid #e5e7eb;
    }

    .log-table td {
        padding: 16px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 14px;
        vertical-align: top;
    }

    .log-table tbody tr:hover {
        background: #f9fafb;
    }

    .log-table tbody tr:last-child td {
        border-bottom: none;
    }

    .action-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-create {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .action-update {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .action-delete {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .status-success {
        color: #059669;
        font-weight: 500;
    }

    .status-failed {
        color: #dc2626;
        font-weight: 500;
    }

    .timestamp {
        color: #6b7280;
        font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
        font-size: 13px;
    }

    .admin-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .admin-name {
        font-weight: 500;
        color: #1a1a1a;
    }

    .admin-email {
        color: #6b7280;
        font-size: 13px;
    }

    .target-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .target-name {
        color: #1a1a1a;
    }

    .target-email {
        color: #6b7280;
        font-size: 13px;
    }

    .details {
        max-width: 300px;
        color: #4b5563;
        font-size: 13px;
        line-height: 1.4;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 32px;
    }

    .pagination-btn {
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .pagination-btn:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .pagination-btn.active {
        background: #3b82f6;
        border-color: #3b82f6;
        color: #ffffff;
    }

    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-info {
        color: #6b7280;
        font-size: 14px;
        margin: 0 16px;
    }

    .empty-state {
        text-align: center;
        padding: 64px 32px;
        color: #6b7280;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .filters {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            justify-content: space-between;
        }

        .log-table {
            font-size: 12px;
        }

        .log-table th,
        .log-table td {
            padding: 12px 8px;
        }
    }

    :root {
        --apple-white: #ffffff;
        --apple-gray-50: #f5f5f7;
        --apple-gray-100: #e8e8ed;
        --apple-gray-200: #d2d2d7;
        --apple-gray-300: #86868b;
        --apple-gray-400: #6e6e73;
        --apple-gray-500: #1d1d1f;
        --apple-blue: #0071e3;
        --apple-light-blue: #147ce5;
        --apple-green: #34c759;
        --apple-red: #ff3b30;
        --apple-orange: #ff9500;
        --primary-color: #0071e3;
        --secondary-color: #f5f5f7;
        --text-color: #1d1d1f;
        --light-gray: #d2d2d7;
        --dark-gray: #86868b;
        --border-radius: 8px;
        --transition: all 0.3s ease;
    }

    .log-changes {
        padding-top: 0.5rem;
        border-top: 1px solid var(--apple-gray-200);
    }

    .log-changes li {
        font-size: 0.875rem;
        color: var(--apple-gray-400);
        padding: 6px 0;
        display: flex;
        align-items: center;
    }

    .log-changes li::before {
        content: "•";
        color: var(--apple-blue);
        font-weight: bold;
        margin-right: 8px;
    }

    /* ปุ่ม toggle */
    .toggle-log-btn {
        background: none;
        border: none;
        color: #0071e3;
        font-size: 14px;
        cursor: pointer;
        padding: 0.3rem 0;
        transition: color 0.2s ease;
    }

    .toggle-log-btn:hover {
        color: #005bb5;
    }

    .toggle-log-btn {
        background: none;
        border: none;
        color: #0071e3;
        font-size: 14px;
        cursor: pointer;
        padding: 0.3rem 0;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s ease;
    }

    .toggle-log-btn:hover {
        color: #005bb5;
    }

    .toggle-icon {
        transition: transform 0.3s ease;
    }

    .toggle-log-btn.active .toggle-icon {
        transform: rotate(180deg);
    }

    /* Log Table Styles */
    .log-row {
        transition: background-color 0.2s ease;
    }

    .log-row:hover {
        background-color: #f9fafb;
    }

    .log-time {
        color: #6b7280;
        font-size: 0.875rem;
    }

    .toggle-details-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        border-radius: 6px;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .toggle-details-btn:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .toggle-icon {
        transition: transform 0.2s ease;
    }

    .toggle-icon.rotated {
        transform: rotate(180deg);
    }

    .no-details {
        color: #9ca3af;
        font-style: italic;
    }

    /* ========== Log Toggle Styles ========== */
    .log-changes {
        height: 0;
        padding: 0;
        border: none;
        transition: all 0.3s ease;
    }

    .log-changes.hidden {
        visibility: collapse;
        /* ซ่อนได้แบบไม่เว้นช่อง */
    }

    .log-details-inner {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, opacity 0.4s ease;
    }

    .log-details-inner.show {
        max-height: 1000px;
        opacity: 1;
    }


    /* ปุ่ม toggle ไอคอนหมุน */
    .toggle-icon {
        transition: transform 0.3s ease;
    }

    /* ตัวอย่างเสริม: active state ของปุ่ม */
    .toggle-log-btn.active .toggle-icon {
        transform: rotate(180deg);
    }

    .details-header h4 {
        margin: 0 0 16px 0;
        color: #1f2937;
        font-size: 1rem;
        font-weight: 600;
    }

    .changes-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .change-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
    }

    .change-field {
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
    }

    .change-value {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .change-old {
        color: #dc2626;
        text-decoration: line-through;
        font-weight: 500;
    }

    .change-new {
        color: #059669;
        font-weight: 600;
    }

    .change-arrow {
        color: #6b7280;
        font-weight: bold;
    }

    .change-status {
        color: #4b5563;
    }

    .no-changes {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 16px;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        color: #6b7280;
        font-style: italic;
    }

    /* Status Styles */
    .status {
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-create {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .status-update {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .status-delete {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .status-success {
        color: #059669;
        font-weight: 600;
    }

    .status-failed {
        color: #dc2626;
        font-weight: 600;
    }

    /* Empty State */
    .logs__empty {
        text-align: center;
        padding: 48px 32px;
        color: #6b7280;
    }

    .logs__empty i {
        font-size: 2rem;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    .not__found__text {
        margin: 0;
        font-size: 1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .log-details-content {
            padding: 16px;
            margin: 0 8px;
        }

        .change-value {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .toggle-details-btn {
            padding: 4px 8px;
            font-size: 0.8rem;
        }
    }
</style> -->



<div class="log-container">
    <div class="log-header">
        <h1 class="log-title">Book Management Log</h1>
        <p class="log-subtitle">ประวัติการจัดการหนังสือในระบบ</p>
    </div>

    <div class="filters">
        <div class="filter-group">
            <label class="filter-label">การดำเนินการ:</label>
            <select class="filter-select" id="actionFilter">
                <option value="">ทั้งหมด</option>
                <option value="create">เพิ่มหนังสือ</option>
                <option value="update">แก้ไขหนังสือ</option>
                <option value="delete">ลบหนังสือ</option>
            </select>
        </div>

        <div class="filter-group">
            <label class="filter-label">สถานะ:</label>
            <select class="filter-select" id="statusFilter">
                <option value="">ทั้งหมด</option>
                <option value="success">สำเร็จ</option>
                <option value="failed">ล้มเหลว</option>
            </select>
        </div>

        <div class="filter-group">
            <label class="filter-label">ปีที่ออก:</label>
            <select class="filter-select" id="yearFilter">
                <option value="">ทั้งหมด</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
                <option value="2021">2021</option>
            </select>
        </div>

        <div class="filter-group">
            <label class="filter-label">วันที่:</label>
            <input type="date" class="filter-input" id="dateFilter">
        </div>

        <div class="filter-group">
            <label class="filter-label">ค้นหา:</label>
            <input type="text" class="filter-input" placeholder="ชื่อหนังสือ หรือ ผู้ดูแล" id="searchFilter">
        </div>
    </div>

    <table class="log-table" id="logTable">
        <thead>
            <tr>
                <th>วันที่/เวลา</th>
                <th>ผู้ดูแลระบบ</th>
                <th>การดำเนินการ</th>
                <th>ข้อมูลหนังสือ</th>
                <th>ไฟล์</th>
                <th>รายละเอียดการเปลี่ยนแปลง</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody id="logTableBody">
            <?php if (!empty($displayLog)): ?>
                <?php foreach ($displayLog as $index => $log):
                    $oldData = json_decode($log['log_details'], true);
                    $newData = json_decode($log['log_newdetails'], true);
                    $hasChanges = strtoupper($log['log_action']) === 'UPDATE' && !empty($oldData) && !empty($newData);
                    $uniqueId = 'log-' . ($log['log_id'] ?? $index);
                    ?>
                    <tr class="log-row">
                        <td>
                            <?= FullDate($log['log_date']); ?><br>
                            <span class="log-time"><?= date('H:i:s', strtotime($log['log_date'] ?? '')) ?></span>
                        </td>
                        <td>
                            <div class="admin-info">
                                <div class="admin-name">${log.adminName}</div>
                                <div class="admin-email">${log.adminEmail}</div>
                            </div>
                        </td>
                        </td>
                        <td>
                            <?= match (strtoupper($log['log_action'])) {
                                'CREATE' => '<span class="status status-create">สร้าง</span>',
                                'UPDATE' => '<span class="status status-update">อัปเดต</span>',
                                'DELETE' => '<span class="status status-delete">ลบ</span>',
                                default => '<span class="status">' . htmlspecialchars($log['log_action']) . '</span>',
                            }; ?>
                        </td>
                        <td>
                            <div class="book-info">
                                <div class="book-T">
                                    <?= htmlspecialchars($newData['book_name'] ?? $oldData['book_name'] ?? '') ?>
                                </div>
                                <div class="book-details">
                                    <div class="book-meta">
                                        <span class="book-pages">📄
                                            <?= htmlspecialchars($newData['pages'] ?? $oldData['pages'] ?? '') ?> หน้า</span>
                                        <span class="book-year">📅
                                            <?= htmlspecialchars($newData['fisical_year'] ?? $oldData['fisical_year'] ?? '') ?></span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="#" class="file-link file-img">📷
                                <?= htmlspecialchars($newData['img'] ?? $oldData['img'] ?? '') ?></a>`;
                            <a href="#" class="file-link file-pdf">📄
                                <?= htmlspecialchars($newData['pdfFile'] ?? $oldData['pdfFile'] ?? '') ?></a>`;
                            <span style="color: #9ca3af; font-size: 12px;">ไม่มีไฟล์</span>';
                            <div class="file-links">${links}</div>`;
                        </td>
                        <td>
                            <?php if ($hasChanges): ?>
                                <button class="toggle-log-btn" onclick="toggleLogChanges('<?= $uniqueId ?>')">
                                    <i class="fas fa-chevron-down toggle-icon" id="icon-<?= $uniqueId ?>"></i>
                                    <span>ดูรายละเอียดการเปลี่ยนแปลง</span>
                                </button>
                            <?php else: ?>
                                <span class="no-details">-</span>
                            <?php endif; ?>
                        </td>
                        <!-- <td><?= htmlspecialchars($log['log_ip'] ?? '') ?></td> -->
                        <td>
                            <?= strtoupper($log['log_details']) === 'SUCCESS' ?
                                '<span class="status-success">สำเร็จ</span>' :
                                '<span class="status-failed">ล้มเหลว</span>'; ?>
                        </td>
                    </tr>

                    <?php if ($hasChanges): ?>
                        <tr class="log-changes hidden" id="details-<?= $uniqueId ?>">
                            <td colspan="6">
                                <div class="log-details-inner" id="inner-<?= $uniqueId ?>">
                                    <div class="log-details-content">
                                        <div class="details-header">
                                            <h4><?= $headerChange ?? 'รายละเอียดการเปลี่ยนแปลง'; ?></h4>
                                        </div>
                                        <div class="changes-details"></div>
                                        <ul class="changes-list">
                                            <?php
                                            $hasValidChanges = false;
                                            foreach ($oldData as $key => $oldValue):
                                                // Skip password if new password is empty
                                                if ($key === 'password' && empty($newData[$key]))
                                                    continue;

                                                // Skip if no change detected
                                                if (!isset($newData[$key]) || strval($newData[$key]) === strval($oldValue))
                                                    continue;

                                                $hasValidChanges = true;
                                                $label = $keyLabels[$key] ?? ucfirst($key);
                                                ?>

                                                <div class="change-item">
                                                    <span class="change-field"><?= htmlspecialchars($label) ?>:</span>
                                                    <?php if ($key === 'password'): ?>
                                                        <li class="change-value">
                                                            <span class="change-status">รหัสผ่านถูกเปลี่ยนเป็น</span>
                                                            <span class="change-new">"<?= htmlspecialchars($newData[$key]) ?>"</span>
                                                        </li>
                                                    <?php elseif ($key === 'urole'): ?>
                                                        <?php
                                                        $oldRole = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                        $newRole = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                        ?>
                                                        <li class="change-value">
                                                            <span class="change-old">"<?= htmlspecialchars($oldRole) ?>"</span>
                                                            <span class="change-arrow">→</span>
                                                            <span class="change-new">"<?= htmlspecialchars($newRole) ?>"</span>
                                                        </li>
                                                    <?php else: ?>
                                                        <li class="change-value">
                                                            <span class="change-old">"<?= htmlspecialchars($oldValue) ?>"</span>
                                                            <span class="change-arrow">→</span>
                                                            <span class="change-new">"<?= htmlspecialchars($newData[$key]) ?>"</span>
                                                        </li>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>

                                            <?php if (!$hasValidChanges): ?>
                                                <div class="no-changes">
                                                    <i class="fas fa-info-circle"></i>
                                                    <span>ไม่พบการเปลี่ยนแปลงข้อมูล</span>
                                                </div>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="logs__empty">
                        <i class="fas fa-circle-exclamation"></i>
                        <p class="not__found__text">ไม่พบประวัติการจัดการ</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <button class="pagination-btn" id="prevBtn" onclick="changePage(-1)">← ก่อนหน้า</button>
        <span class="pagination-info" id="pageInfo">หน้า 1 จาก 10</span>
        <button class="pagination-btn" id="nextBtn" onclick="changePage(1)">ถัดไป →</button>
    </div>

</div>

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
</script>