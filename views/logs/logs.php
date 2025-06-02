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

<!-- ค้นหาและฟิลเตอร์ -->
<!-- <div class="SearchFilter" method="GET" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
    <div class="inputSearchFilter">
        <?php
        $search = "";
        if (isset($_GET['s'])) {
            $search = $_GET['s'];
        }
        ?>
        <form method="GET" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
            <div class="inputSearch">
                <input type="search" name="s" placeholder="ค้นหา" value="<?= $search ?? ''; ?>"
                    class="styled-search-input">
                <button type="submit" class="styled-search-button">
                    <i class="fa-solid fa-search"></i>
                </button>
            </div>
        </form>
        <div class="inputFilterContainer">
            <div class="inputFilter">
                <a href="<?= BASE_URL; ?>/logs-books/create"
                    class="<?= $request_uri === '/logs-books/create' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> สร้าง
                </a>
                <a href="<?= BASE_URL; ?>/logs-books/update"
                    class="<?= $request_uri === '/logs-books/update' ? 'active' : ''; ?>">
                    <i class="fas fa-edit"></i> แก้ไข
                </a>
                <a href="<?= BASE_URL; ?>/logs-books/delete"
                    class="<?= $request_uri === '/logs-books/delete' ? 'active' : ''; ?>">
                    <i class="fas fa-trash-alt"></i> ลบ
                </a>
            </div>

            <span class="moreFilterBtn" id="openMoreFilter">
                <i class="fas fa-filter"></i> ตั้งค่าการค้นหา
            </span>
        </div>
    </div>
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
</div> -->

<!-- แสดงตัวกรองที่เลือก -->
<!-- <div class="active-filters">
        <div class="filter-tag">
            หมวดหมู่: นวนิยาย <span class="remove">×</span>
        </div>
        <div class="filter-tag">
            ปีที่พิมพ์: 2023 <span class="remove">×</span>
        </div>
    </div> -->

<div class="log__container">
    <!-- <div class="log-header">
        <h1 class="log-title">Admin Account Management Log</h1>
        <p class="log-subtitle">ประวัติการจัดการบัญชีผู้ใช้โดยผู้ดูแลระบบ</p>
    </div>

    <div class="filters">
        <div class="filter-group">
            <label class="filter-label">การดำเนินการ:</label>
            <select class="filter-select" id="actionFilter">
                <option value="">ทั้งหมด</option>
                <option value="create">สร้างบัญชี</option>
                <option value="update">แก้ไขบัญชี</option>
                <option value="delete">ลบบัญชี</option>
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
            <label class="filter-label">วันที่:</label>
            <input type="date" class="filter-input" id="dateFilter">
        </div>

        <div class="filter-group">
            <label class="filter-label">ค้นหา:</label>
            <input type="text" class="filter-input" placeholder="ชื่อผู้ดูแล หรือ อีเมล" id="searchFilter">
        </div>
    </div> -->

    <?php if (!empty($displayLog)): ?>
        <div class="log__header">
            <h2><?= $headerTable; ?></h2>
            <p class="log-count"><strong><?= count($displayLog); ?></strong> รายการ</p>
        </div>
    <?php endif; ?>

    <div class="table__log">
        <table class="table">
            <thead class="table__log__header">
                <tr class="table__log__header">
                    <th class="bold">วันที่/เวลา</th>
                    <th class="bold">ผู้ดูแลระบบ</th>
                    <th class="bold">การดำเนินการ</th>
                    <th class="bold">เป้าหมาย</th>
                    <th class="bold">สถานะ</th>
                    <th class="bold"></th>
                </tr>
            </thead>
            <tbody>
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
                                <?= htmlspecialchars($newData['title'] ?? $oldData['title'] ?? '') ?>
                                <?= htmlspecialchars($newData['firstname'] ?? $oldData['firstname'] ?? '') ?>
                                <?= htmlspecialchars($newData['lastname'] ?? $oldData['lastname'] ?? '') ?>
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
                                <?= htmlspecialchars($newData['book_name'] ?? $oldData['book_name'] ?? '') ?>
                                <?= htmlspecialchars($newData['title'] ?? $oldData['title'] ?? '') ?>
                                <?= htmlspecialchars($newData['firstname'] ?? $oldData['firstname'] ?? '') ?>
                                <?= htmlspecialchars($newData['lastname'] ?? $oldData['lastname'] ?? '') ?>
                            </td>
                            <td>
                                <?= strtoupper($log['log_details']) === 'SUCCESS' ?
                                    '<span class="status-success">สำเร็จ</span>' :
                                    '<span class="status-failed">ล้มเหลว</span>'; ?>
                            </td>
                            <td>
                                <?php if ($hasChanges): ?>
                                    <button class="toggle-log-btn" onclick="toggleLogChanges('<?= $uniqueId ?>')">
                                        <i class="fas fa-chevron-down toggle-icon" id="icon-<?= $uniqueId ?>"></i>
                                        <span>รายละเอียด</span>
                                    </button>
                                <?php else: ?>
                                    <span class="no-details">-</span>
                                <?php endif; ?>
                            </td>
                            <!-- <td><?= htmlspecialchars($log['log_ip'] ?? '') ?></td> -->
                        </tr>

                        <?php if ($hasChanges): ?>
                            <tr class="log-changes hidden" id="details-<?= $uniqueId ?>">
                                <td colspan="6">
                                    <div class="log-details-inner" id="inner-<?= $uniqueId ?>">
                                        <div class="log-details-content">
                                            <div class="details-header">
                                                <h4><?= $headerChange ?? 'รายละเอียดการเปลี่ยนแปลง'; ?></h4>
                                            </div>
                                            <div class="changes-list">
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
                                                            <div class="change-value">
                                                                <span class="change-status">รหัสผ่านถูกเปลี่ยนเป็น</span>
                                                                <span class="change-new">"<?= htmlspecialchars($newData[$key]) ?>"</span>
                                                            </div>
                                                        <?php elseif ($key === 'urole'): ?>
                                                            <?php
                                                            $oldRole = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                            $newRole = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                            ?>
                                                            <div class="change-value">
                                                                <span class="change-old">"<?= htmlspecialchars($oldRole) ?>"</span>
                                                                <span class="change-arrow">→</span>
                                                                <span class="change-new">"<?= htmlspecialchars($newRole) ?>"</span>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="change-value">
                                                                <span class="change-old">"<?= htmlspecialchars($oldValue) ?>"</span>
                                                                <span class="change-arrow">→</span>
                                                                <span class="change-new">"<?= htmlspecialchars($newData[$key]) ?>"</span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>

                                                <?php if (!$hasValidChanges): ?>
                                                    <div class="no-changes">
                                                        <i class="fas fa-info-circle"></i>
                                                        <span>ไม่พบการเปลี่ยนแปลงข้อมูล</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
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
    </div>
</div>

<div class="pagination">
    <button class="pagination-btn" id="prevBtn" onclick="changePage(-1)">← ก่อนหน้า</button>
    <span class="pagination-info" id="pageInfo">หน้า 1 จาก 10</span>
    <button class="pagination-btn" id="nextBtn" onclick="changePage(1)">ถัดไป →</button>
</div>



<!-- <td>
    <?php if (strpos($_SERVER['REQUEST_URI'], "/logs-books") !== false): ?>
        <?= $detail_01; ?>: <?= htmlspecialchars($newData['pages'] ?? $oldData['pages'] ?? '-') ?> หน้า,
        <?= $detail_02; ?>: <?= htmlspecialchars($newData['category'] ?? $oldData['category'] ?? '-') ?>,
        <?= $detail_03; ?>: <?= htmlspecialchars($newData['department'] ?? $oldData['department'] ?? '-') ?>
        <?php if (!empty($detail_04)): ?>
            , <?= $detail_04; ?>:
            <?= htmlspecialchars($newData['fiscal_year'] ?? $oldData['fiscal_year'] ?? '-') ?>
        <?php endif; ?>
    <?php else: ?>
        <?= $detail_01; ?>:
        <?= intval($newData['urole'] ?? $oldData['urole'] ?? 0) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป' ?>,
        <?= $detail_02; ?>: <?= FullDate($log['log_date']); ?>,
        <?= $detail_03; ?>: <?= date('H:i:s', strtotime($log['log_date'] ?? '')) ?>
    <?php endif; ?>
</td> -->

<!-- <script>
    function toggleLogChanges() {
        const allLogs = document.querySelectorAll('.log-changes');
        const allButtons = document.querySelectorAll('.toggle-log-btn');
        // const targetLog = button.nextElementSibling;
        // const isOpen = targetLog.classList.contains("show");

        // const detailsRow = document.getElementById('details-' + uniqueId);
        // const icon = document.getElementById('icon-' + uniqueId);

        allLogs.classList.add('show');
        icon.classList.add('rotated');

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
</script> -->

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
            if (text) text.textContent = 'รายละเอียด';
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

<!-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        // เปิด-ปิด Modal
        const moreFilterModal = document.getElementById('moreFilterModal');
        const openMoreFilterBtn = document.getElementById('openMoreFilter');
        const closeMoreFilterBtn = document.getElementById('closeMoreFilter');

        openMoreFilterBtn.addEventListener('click', function () {
            moreFilterModal.classList.add('active');
        });

        closeMoreFilterBtn.addEventListener('click', function () {
            moreFilterModal.classList.remove('active');
        });

        // ปิด modal เมื่อคลิกพื้นหลัง
        window.addEventListener('click', function (event) {
            if (event.target === moreFilterModal) {
                moreFilterModal.classList.remove('active');
            }
        });

        // ปุ่มค้นหาและรีเซ็ต
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');

        searchBtn.addEventListener('click', function () {
            // ทำการค้นหาและปิด modal
            moreFilterModal.classList.remove('active');

            // จำลองการเพิ่ม filter tag
            addFilterTag();
        });

        resetBtn.addEventListener('click', function () {
            // รีเซ็ตค่าใน input fields
            document.getElementById('searchTitle').value = '';
            document.getElementById('searchAuthor').value = '';
            document.getElementById('searchCategory').value = '';
            document.getElementById('searchYear').value = '';
        });

        // ลบ filter tag
        const removeBtns = document.querySelectorAll('.filter-tag .remove');
        removeBtns.forEach(btn => {
            btn.addEventListener('click', function () {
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
            removeBtn.addEventListener('click', function () {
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
</script> -->