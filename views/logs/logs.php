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

<!-- ส่วนหัว -->
<style>
    /* สไตล์หลักสำหรับหน้า LOG */
    .SearchFilter {
        margin-bottom: 25px;
        position: relative;
    }

    .inputSearchFilter {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* สไตล์การค้นหา */
    .inputSearch {
        display: flex;
        max-width: 400px;
        position: relative;
    }

    .styled-search-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.9rem;
        transition: border-color 0.2s ease;
        outline: none;
    }

    .styled-search-input:focus {
        border-color: #3f51b5;
        box-shadow: 0 0 0 2px rgba(63, 81, 181, 0.1);
    }

    .styled-search-button {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 45px;
        border: none;
        background: transparent;
        color: #3f51b5;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* สไตล์ตัวกรอง */
    .inputFilterContainer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .inputFilter {
        display: flex;
        background-color: #f5f7fa;
        border-radius: 8px;
        overflow: hidden;
    }

    .inputFilter a {
        padding: 10px 15px;
        text-decoration: none;
        color: #555;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .inputFilter a:hover {
        background-color: #e8eaf6;
        color: #3f51b5;
    }

    .inputFilter a.active {
        background-color: #3f51b5;
        color: white;
    }

    .inputFilter a i {
        font-size: 0.8rem;
    }

    .moreFilterBtn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 15px;
        background-color: #e8eaf6;
        color: #3f51b5;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: background-color 0.2s ease;
    }

    .moreFilterBtn:hover {
        background-color: #c5cae9;
    }

    /* สไตล์ Modal ฟิลเตอร์ */
    .inputMoreFilter {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 10px;
        width: 100%;
        max-width: 600px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .search-container {
        padding: 20px;
    }

    .search-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .search-title {
        font-size: 1.2rem;
        margin: 0;
        color: #333;
    }

    .close-modal {
        font-size: 1.5rem;
        color: #777;
        cursor: pointer;
        line-height: 1;
    }

    .search-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .search-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .search-group label {
        font-size: 0.85rem;
        color: #555;
    }

    .search-input {
        padding: 10px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.9rem;
        width: 100%;
        transition: border-color 0.2s ease;
    }

    .search-input:focus {
        border-color: #3f51b5;
        box-shadow: 0 0 0 2px rgba(63, 81, 181, 0.1);
        outline: none;
    }

    .search-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-secondary {
        background-color: #f5f5f5;
        color: #333;
    }

    .btn {
        background-color: #3f51b5;
        color: white;
    }

    .btn:hover {
        background-color: #303f9f;
    }

    .btn-secondary:hover {
        background-color: #e0e0e0;
    }

    /* สไตล์ตัวกรองที่เลือก */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
    }

    .filter-tag {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background-color: #e8eaf6;
        color: #3f51b5;
        border-radius: 16px;
        font-size: 0.8rem;
    }

    .filter-tag .remove {
        cursor: pointer;
        font-weight: bold;
        margin-left: 5px;
    }

    /* สไตล์รายการ Log */
    .user-log-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .user-log-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .user-log-list-header p {
        margin: 0;
    }

    .user-log-list-header .bold {
        font-size: 1.1rem;
        color: #333;
    }

    .user-log-list-header .count {
        font-size: 0.9rem;
        color: #666;
    }

    .user-log-list-header .count .bold {
        font-size: 0.9rem;
        color: #3f51b5;
    }

    .user-log-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background-color: white;
        overflow: hidden;
    }

    .log-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .log-header__details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .log-header__details--name {
        font-weight: 600;
        font-size: 1rem;
        color: #333;
    }

    .log-status {
        display: flex;
        align-items: center;
    }

    .status {
        padding: 5px 10px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status.active {
        background-color: #e8f5e9;
        color: #2e7d32;
    }

    .status.update {
        background-color: #e3f2fd;
        color: #1565c0;
    }

    .status.inactive {
        background-color: #ffebee;
        color: #c62828;
    }

    .log__details p {
        margin: 5px 0;
        font-size: 0.85rem;
        color: #666;
        line-height: 1.5;
    }

    .bold {
        font-weight: 600;
        color: #444;
    }

    /* สไตล์ปุ่มดูรายละเอียด */
    .toggle-log-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px;
        background-color: #f5f7fa;
        border: none;
        border-top: 1px solid #eee;
        cursor: pointer;
        font-size: 0.85rem;
        color: #3f51b5;
        transition: background-color 0.2s ease;
    }

    .toggle-log-btn:hover {
        background-color: #e8eaf6;
    }

    .toggle-icon {
        transition: transform 0.3s ease;
    }

    .toggle-log-btn.active .toggle-icon {
        transform: rotate(180deg);
    }

    /* สไตล์รายละเอียดการเปลี่ยนแปลง */
    .log-changes {
        padding: 15px 20px;
        background-color: #fafafa;
        border-top: 1px solid #eee;
    }

    .log-changes.hidden {
        display: none;
    }

    .log-changes p {
        margin: 0 0 10px 0;
        font-size: 0.9rem;
    }

    .log-changes ul {
        margin: 0;
        padding-left: 20px;
    }

    .log-changes li {
        font-size: 0.85rem;
        color: #555;
        margin-bottom: 5px;
        line-height: 1.5;
    }

    /* สไตล์เมื่อไม่พบข้อมูล */
    .logs__empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 50px 20px;
        background-color: white;
        border-radius: 8px;
        border: 1px dashed #e0e0e0;
    }

    .logs__empty i {
        font-size: 3rem;
        color: #b0bec5;
        margin-bottom: 15px;
    }

    .not__found__text {
        font-size: 1rem;
        color: #757575;
        margin: 0;
    }
</style>

<script>
    /* JavaScript เพื่อการทำงาน Modal และการแสดงรายละเอียด */
    function toggleLogChanges(button) {
        const logChangesElem = button.nextElementSibling;
        logChangesElem.classList.toggle('hidden');
        button.classList.toggle('active');

        const toggleText = button.querySelector('.toggle-text');

        if (logChangesElem.classList.contains('hidden')) {
            toggleText.textContent = 'ดูรายละเอียดการเปลี่ยนแปลง';
        } else {
            toggleText.textContent = 'ซ่อนรายละเอียด';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const openMoreFilter = document.getElementById('openMoreFilter');
        const closeMoreFilter = document.getElementById('closeMoreFilter');
        const moreFilterModal = document.getElementById('moreFilterModal');

        if (openMoreFilter && moreFilterModal) {
            openMoreFilter.addEventListener('click', function() {
                moreFilterModal.style.display = 'block';
            });
        }

        if (closeMoreFilter && moreFilterModal) {
            closeMoreFilter.addEventListener('click', function() {
                moreFilterModal.style.display = 'none';
            });
        }

        // ปิด Modal เมื่อคลิกนอกพื้นที่
        window.addEventListener('click', function(e) {
            if (moreFilterModal && e.target == moreFilterModal) {
                moreFilterModal.style.display = 'none';
            }
        });

        // รีเซ็ตฟอร์ม
        const resetBtn = document.getElementById('resetBtn');

        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                const inputs = document.querySelectorAll('.search-input');

                inputs.forEach(input => {
                    if (input.tagName === 'SELECT') {
                        input.selectedIndex = 0;
                    } else {
                        input.value = '';
                    }
                });
            });
        }

        // ค้นหา (ตัวอย่างเท่านั้น - ต้องปรับให้เข้ากับการส่งข้อมูลจริง)
        const searchBtn = document.getElementById('searchBtn');

        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                // TODO: Implement your search logic here
                moreFilterModal.style.display = 'none';
            });
        }
    });
</script>
<!-- ค้นหาและฟิลเตอร์ -->
<div class="SearchFilter" method="GET" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
    <div class="inputSearchFilter">
        <?php
        $search = "";
        if (isset($_GET['s'])) {
            $search = $_GET['s'];
        }
        ?>
        <form method="GET" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
            <div class="inputSearch">
                <input type="search" name="s" placeholder="ค้นหา" value="<?= $search ?? ''; ?>" class="styled-search-input">
                <button type="submit" class="styled-search-button">
                    <i class="fa-solid fa-search"></i>
                </button>
            </div>
        </form>
        <!-- InputFilter สไตล์ Apple -->
        <div class="inputFilterContainer">
            <div class="inputFilter">
                <a href="<?= BASE_URL; ?>/logs-books/create" class="<?= $request_uri === '/logs-books/create' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> สร้าง
                </a>
                <a href="<?= BASE_URL; ?>/logs-books/update" class="<?= $request_uri === '/logs-books/update' ? 'active' : ''; ?>">
                    <i class="fas fa-edit"></i> แก้ไข
                </a>
                <a href="<?= BASE_URL; ?>/logs-books/delete" class="<?= $request_uri === '/logs-books/delete' ? 'active' : ''; ?>">
                    <i class="fas fa-trash-alt"></i> ลบ
                </a>
            </div>

            <!-- ปุ่มเปิด Modal ฟิลเตอร์ -->
            <span class="moreFilterBtn" id="openMoreFilter">
                <i class="fas fa-filter"></i> ตั้งค่าการค้นหา
            </span>
        </div>
    </div>
    <!-- InputMoreFilter Modal สไตล์ Apple -->
    <div class="inputMoreFilter" id="moreFilterModal">
        <div class="search-container">
            <div class="search-header">
                <h2 class="search-title">ค้นหาและกรองข้อมูล</h2>
                <span class="close-modal" id="closeMoreFilter">×</span>
            </div>

            <div class="search-row">
                <div class="search-group">
                    <label for="searchTitle">ชื่อหนังสือ</label>
                    <input type="text" id="searchTitle" class="search-input" placeholder="ค้นหาตามชื่อหนังสือ">
                </div>
            </div>

            <div class="search-row">
                <div class="search-group">
                    <label for="searchCategory">หมวดหมู่</label>
                    <select id="searchCategory" class="search-input">
                        <option value="" disabled selected>--- เลือกหมวดหมู่ ---</option>
                        <option value="กองสารบรรณ">กองสารบรรณ</option>
                        <option value="โรงเรียนสารบรรณ">โรงเรียนสารบรรณ</option>
                        <option value="กองโรงพิมพ์">กองโรงพิมพ์</option>
                    </select>
                </div>
                <div class="search-group">
                    <label for="searchYear">การกระทำ</label>
                    <select id="searchYear" class="search-input">
                        <option value="">ทั้งหมด</option>
                        <option value="2024">เพิ่ม</option>
                        <option value="2023">แก้ไข</option>
                        <option value="2022">ลบ</option>
                    </select>
                </div>
            </div>

            <div class="search-actions" style="justify-content: flex-end; margin-top: 20px;">
                <button class="btn btn-secondary" id="resetBtn">รีเซ็ต</button>
                <button class="btn" id="searchBtn">ค้นหา</button>
            </div>
        </div>
    </div>
</div>

<!-- แสดงตัวกรองที่เลือก -->
<!-- <div class="active-filters">
        <div class="filter-tag">
            หมวดหมู่: นวนิยาย <span class="remove">×</span>
        </div>
        <div class="filter-tag">
            ปีที่พิมพ์: 2023 <span class="remove">×</span>
        </div>
    </div> -->


<?php if (!empty($displayLog)): ?>
    <div class="log-wrapper">
        <div class="log-header-bar">
            <h2><?= $headerTable; ?></h2>
            <p class="log-count">📄 <strong><?= count($displayLog); ?></strong> รายการ</p>
            <button id="toggleDarkMode" class="btn-toggle-mode">🌙 Dark Mode</button>
        </div>

        <div class="log-grid">
            <?php foreach ($displayLog as $log):
                $oldData = json_decode($log['log_details'], true);
                $newData = json_decode($log['log_newdetails'], true);
            ?>
                <div class="log-card">
                    <div class="log-card-header">
                        <div class="log-title">
                            <strong>
                                <?= htmlspecialchars($newData['book_name'] ?? $oldData['book_name'] ?? '') ?>
                                <?= htmlspecialchars($newData['title'] ?? $oldData['title'] ?? '') ?>
                                <?= htmlspecialchars($newData['firstname'] ?? $oldData['firstname'] ?? '') ?>
                                <?= htmlspecialchars($newData['lastname'] ?? $oldData['lastname'] ?? '') ?>
                            </strong>
                            <div class="log-badge">
                                <?= match (strtoupper($log['log_action'])) {
                                    'CREATE' => '<span class="status status-create">สร้าง</span>',
                                    'UPDATE' => '<span class="status status-update">อัปเดต</span>',
                                    'DELETE' => '<span class="status status-delete">ลบ</span>',
                                }; ?>
                            </div>
                        </div>

                        <div class="log-meta">
                            <?php if (strpos($_SERVER['REQUEST_URI'], "/logs-books") !== false): ?>
                                <p>
                                    📘 <strong><?= $detail_01; ?>:</strong> <?= htmlspecialchars($newData['pages'] ?? $oldData['pages'] ?? '-') ?> หน้า
                                    | <strong><?= $detail_02; ?>:</strong> <?= htmlspecialchars($newData['category'] ?? $oldData['category'] ?? '-') ?>
                                    | <strong><?= $detail_03; ?>:</strong> <?= htmlspecialchars($newData['department'] ?? $oldData['department'] ?? '-') ?>
                                    <?php if (!empty($detail_04)): ?>
                                        | <strong><?= $detail_04; ?>:</strong> <?= htmlspecialchars($newData['fiscal_year'] ?? $oldData['fiscal_year'] ?? '-') ?>
                                    <?php endif; ?>
                                </p>
                            <?php else: ?>
                                <p>
                                    👤 <strong><?= $detail_01; ?>:</strong> <?= intval($newData['urole'] ?? $oldData['urole'] ?? 0) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป' ?>
                                    | <strong><?= $detail_02; ?>:</strong> <?= FullDate($log['log_date']); ?>
                                    | <strong><?= $detail_03; ?>:</strong> <?= date('H:i:s', strtotime($log['log_date'] ?? '')) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (strtoupper($log['log_action']) === 'UPDATE' && !empty($oldData) && !empty($newData)): ?>
                        <button class="toggle-log-btn" onclick="toggleLogChanges(this)">
                            <i class="fas fa-chevron-down toggle-icon"></i>
                            <span class="toggle-text">ดูรายละเอียดการเปลี่ยนแปลง</span>
                        </button>
                        <div class="log-changes hidden">
                            <p><strong><?= $headerChange; ?></strong></p>
                            <ul>
                                <?php foreach ($oldData as $key => $oldValue):
                                    if ($key === 'password' && empty($newData[$key])) continue;
                                    if (!isset($newData[$key]) || strval($newData[$key]) === strval($oldValue)) continue;

                                    $label = $keyLabels[$key] ?? ucfirst($key);

                                    if ($key === 'password') {
                                        echo "<li>{$label} ถูกเปลี่ยนเป็น \"" . htmlspecialchars($newData[$key]) . "\"</li>";
                                    } elseif ($key === 'urole') {
                                        $oldRole = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                        $newRole = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                        echo "<li>{$label}: \"{$oldRole}\" → \"{$newRole}\"</li>";
                                    } else {
                                        echo "<li>{$label} \"" . htmlspecialchars($oldValue) . "\" เปลี่ยนเป็น \"" . htmlspecialchars($newData[$key]) . "\"</li>";
                                    }
                                endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="logs__empty">
        <i class="fas fa-circle-exclamation"></i>
        <p class="not__found__text">ไม่พบประวัติการจัดการ</p>
    </div>
<?php endif; ?>


<style>
    :root {
        --primary: #007aff;
        --bg: #fff;
        --card-bg: #f9f9f9;
        --text: #333;
        --border: #ddd;
    }

    body.dark-mode {
        --bg: #1e1e1e;
        --card-bg: #2a2a2a;
        --text: #f0f0f0;
        --border: #444;
    }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        margin: 0;
        padding: 0;
    }

    .log-wrapper {
        max-width: 1100px;
        margin: auto;
        padding: 40px 20px;
    }

    .log-header-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .log-header-bar h2 {
        font-size: 24px;
        font-weight: 600;
    }

    .log-count {
        font-size: 14px;
        color: var(--text);
    }

    .btn-toggle-mode {
        padding: 6px 14px;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
    }

    .log-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }

    .log-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        transition: box-shadow 0.2s ease;
    }

    .log-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    .log-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .status {
        font-size: 12px;
        padding: 3px 10px;
        border-radius: 12px;
        font-weight: 500;
    }

    .status-create {
        background: #e6f0ff;
        color: #007aff;
    }

    .status-update {
        background: #fff3cd;
        color: #856404;
    }

    .status-delete {
        background: #f8d7da;
        color: #721c24;
    }

    .log-meta p {
        font-size: 14px;
        line-height: 1.5;
    }

    .toggle-log-btn {
        margin-top: 10px;
        font-size: 14px;
        color: var(--primary);
        background: transparent;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .toggle-icon {
        transition: transform 0.3s ease;
    }

    .rotate-180 {
        transform: rotate(180deg);
    }

    .log-changes {
        margin-top: 12px;
        border-top: 1px dashed var(--border);
        padding-top: 12px;
        font-size: 14px;
    }

    .log-changes ul {
        padding-left: 20px;
        margin-top: 6px;
    }

    .log-changes li {
        margin-bottom: 6px;
    }

    .logs__empty {
        text-align: center;
        padding: 60px;
        color: #999;
    }

    .hidden {
        display: none;
    }
</style>


<script>
    function toggleLogChanges(btn) {
        const changes = btn.nextElementSibling;
        const icon = btn.querySelector('.toggle-icon');
        const text = btn.querySelector('.toggle-text');

        changes.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');

        text.textContent = changes.classList.contains('hidden') ? "ดูรายละเอียดการเปลี่ยนแปลง" : "ซ่อนรายละเอียด";
    }

    // Toggle Dark Mode
    document.getElementById('toggleDarkMode')?.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        this.textContent = document.body.classList.contains('dark-mode') ? '☀️ Light Mode' : '🌙 Dark Mode';
    });
</script>


<script>
    function toggleLogChanges(btn) {
        const logChanges = btn.nextElementSibling;
        const icon = btn.querySelector('.toggle-icon');
        const text = btn.querySelector('.toggle-text');

        logChanges.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');

        if (logChanges.classList.contains('hidden')) {
            text.textContent = 'ดูรายละเอียดการเปลี่ยนแปลง';
        } else {
            text.textContent = 'ซ่อนรายละเอียด';
        }
    }
</script>


<!-- <script>
    function toggleLogChanges(button) {
        const allLogs = document.querySelectorAll('.log-changes');
        const allButtons = document.querySelectorAll('.toggle-log-btn');
        const targetLog = button.nextElementSibling;
        const isOpen = targetLog.classList.contains("show");

        // ปิดทั้งหมดก่อน
        allLogs.forEach(log => log.classList.remove("show"));
        allButtons.forEach(btn => {
            btn.classList.remove("active");
            const icon = btn.querySelector('.toggle-icon');
            const text = btn.querySelector('.toggle-text');
            if (icon) icon.style.transform = "rotate(0deg)";
            if (text) text.textContent = "ดูรายละเอียดการเปลี่ยนแปลง";
        });

        // เปิดเฉพาะตัวที่คลิก (ถ้ายังไม่เปิด)
        if (!isOpen) {
            targetLog.classList.add("show");
            button.classList.add("active");
            const icon = button.querySelector('.toggle-icon');
            const text = button.querySelector('.toggle-text');
            if (icon) icon.style.transform = "rotate(180deg)";
            if (text) text.textContent = "ซ่อนรายละเอียด";
        }
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // เปิด-ปิด Modal
        const moreFilterModal = document.getElementById('moreFilterModal');
        const openMoreFilterBtn = document.getElementById('openMoreFilter');
        const closeMoreFilterBtn = document.getElementById('closeMoreFilter');

        openMoreFilterBtn.addEventListener('click', function() {
            moreFilterModal.classList.add('active');
        });

        closeMoreFilterBtn.addEventListener('click', function() {
            moreFilterModal.classList.remove('active');
        });

        // ปิด modal เมื่อคลิกพื้นหลัง
        window.addEventListener('click', function(event) {
            if (event.target === moreFilterModal) {
                moreFilterModal.classList.remove('active');
            }
        });

        // ปุ่มค้นหาและรีเซ็ต
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');

        searchBtn.addEventListener('click', function() {
            // ทำการค้นหาและปิด modal
            moreFilterModal.classList.remove('active');

            // จำลองการเพิ่ม filter tag
            addFilterTag();
        });

        resetBtn.addEventListener('click', function() {
            // รีเซ็ตค่าใน input fields
            document.getElementById('searchTitle').value = '';
            document.getElementById('searchAuthor').value = '';
            document.getElementById('searchCategory').value = '';
            document.getElementById('searchYear').value = '';
        });

        // ลบ filter tag
        const removeBtns = document.querySelectorAll('.filter-tag .remove');
        removeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                this.parentElement.remove();
            });
        });

        // จำลองการเพิ่ม filter tag
        function addFilterTag() {
            const title = document.getElementById('searchTitle').value;
            if (!title) return;

            const filters = document.querySelector('.active-filters');
            const newTag = document.createElement('div');
            newTag.classList.add('filter-tag');
            newTag.innerHTML = `ชื่อ: ${title} <span class="remove">×</span>`;

            filters.appendChild(newTag);

            // เพิ่ม event listener สำหรับการลบ tag
            const removeBtn = newTag.querySelector('.remove');
            removeBtn.addEventListener('click', function() {
                newTag.remove();
            });
        }

        // // เพิ่มการเลือก InputFilter
        // const filterLinks = document.querySelectorAll('.inputFilter a');
        // filterLinks.forEach(link => {
        //     link.addEventListener('click', function(e) {
        //         // ลบ class active จากทุกลิงก์
        //         filterLinks.forEach(l => l.classList.remove('active'));

        //         // เพิ่ม class active ให้กับลิงก์ที่คลิก
        //         this.classList.add('active');
        //     });
        // });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const links = document.querySelectorAll(".inputFilter a");

        links.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();

                // ลบ active เดิม
                links.forEach(l => l.classList.remove("active"));

                // ใส่ active ใหม่
                this.classList.add("active");

                // รอ animation ก่อนเปลี่ยนหน้า
                const href = this.getAttribute("href");
                setTimeout(() => {
                    window.location.href = href;
                }, 300); // หน่วง 300ms เพื่อให้เห็น effect
            });
        });
    });
</script> -->