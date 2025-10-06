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

    <!-- ======== Breadcrumb ============= -->
    <div class="breadcrumb">
        <?php
        include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
        ?>
    </div>

    <!-- ======== Filters ============= -->
    <div class="filters">

        <?php

        // รับค่าจาก $data ที่ส่งมาจาก Controller ผ่าน Log-template.php
        
        // รับค่าจาก $data ที่ส่งมาจาก Controller ผ่าน Log-template.php
        $startDate = $data['startDate'] ?? ($_GET['start_date'] ?? '');
        $endDate = $data['endDate'] ?? ($_GET['end_date'] ?? '');
        $search = $data['search'] ?? ($_GET['s'] ?? '');
        $action = $data['action'] ?? ($_GET['action'] ?? '');

        // เรียก Controller พร้อมพารามิเตอร์
        $controller = new LogsController($db);

        $data = $controller->getPaginatedBookLogs($page, $search, $action, $startDate, $endDate);

        // **เพิ่มบรรทัดนี้เพื่อกำหนดตัวแปร $logs ให้ถูกต้อง**
        $logs = $data['logs'] ?? [];

        ?>

        <form id="logFilterForm" class="search-filter-form">
            <div class="filter-bar">
                <div class="filter-labels">
                    <input type="search" name="s" placeholder="ชื่อหนังสือ หรือ ผู้ดูแล"
                        value="<?= htmlspecialchars($_GET['s'] ?? '') ?>" class="filter-input" />
                    <button type="submit" class="styled-search-button">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>

                <select name="action" class="filter-select auto-submit">
                    <option value="">ทั้งหมด</option>
                    <option value="create" <?= ($_GET['action'] ?? '') === 'create' ? 'selected' : '' ?>>เพิ่มหนังสือ
                    </option>
                    <option value="update" <?= ($_GET['action'] ?? '') === 'update' ? 'selected' : '' ?>>แก้ไขหนังสือ
                    </option>
                    <option value="delete" <?= ($_GET['action'] ?? '') === 'delete' ? 'selected' : '' ?>>ลบหนังสือ</option>
                </select>

                <div class="filter-group">
                    <label class="filter-label">วันที่เริ่มต้น</label>
                    <input type="date" class="filter-input auto-submit" id="dateFilter" name="start_date"
                        value="<?= htmlspecialchars($startDate ?? '') ?>">
                </div>

                <div class="filter-group">
                    <label class="filter-label">วันที่สิ้นสุด</label>
                    <input type="date" class="filter-input auto-submit" id="endDateFilter" name="end_date"
                        value="<?= htmlspecialchars($endDate ?? '') ?>">
                </div>
            </div>
            <!-- ปุ่ม Reset -->
            <button type="button" class="reset-button" onclick="window.location.href='/logs-books';">
                <i class="fas fa-undo"></i> ล้างค่า

            </button>
        </form>

    </div>

    <?php if (!empty($displayLog)): ?>
        <div class="log__header">
            <h2><span class="bold"><?= $headerTable; ?></span></h2>
            <p class="log__count"><span class="bold"><?= count($displayLog); ?></span> รายการ</p>
        </div>
    <?php endif; ?>
    <div class="table__log">
        <table class="table">
            <thead class="table__log__header">
                <tr>
                    <th class="bold">วันที่/เวลา</th>
                    <th class="bold">ผู้ดูแลระบบ</th>
                    <th class="bold">การดำเนินการ</th>
                    <th class="bold">เป้าหมาย</th>
                    <th class="bold">สถานะ</th>
                    <th class="bold more"></th>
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
                                <?= htmlspecialchars($log['action_by']); ?>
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
                                <?= htmlspecialchars($newData['title'] ?? $oldData['title'] ?? '') ?>
                                <?= htmlspecialchars($newData['firstname'] ?? $oldData['firstname'] ?? '') ?>
                                <?= htmlspecialchars($newData['lastname'] ?? $oldData['lastname'] ?? '') ?>
                            </td>
                            <td>
                                <?= strtoupper($log['log_status']) === 'SUCCESS' ?
                                    '<span class="status status-success">สำเร็จ</span>' :
                                    '<span class="status status-failed">ล้มเหลว</span>'; ?>
                            </td>
                            <td>
                                <?php if ($hasChanges): ?>
                                    <span class="toggle-log-btn" onclick="toggleLogChanges('<?= $uniqueId ?>')">
                                        <i class="fas fa-chevron-down toggle-icon" id="icon-<?= $uniqueId ?>"></i>
                                        <span>รายละเอียด</span>
                                    </span>
                                <?php else: ?>
                                    <span class="no-details">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php if ($hasChanges): ?>
                            <tr class="log-changes hidden" id="details-<?= $uniqueId ?>">
                                <td colspan="6">
                                    <div class="log-details-inner" id="inner-<?= $uniqueId ?>">
                                        <div class="log-details-content">
                                            <div class="details-header">
                                                <h4 class="bold"><?= $headerChange; ?></h4>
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
        const button = document.querySelector(`span[onclick="toggleLogChanges('${uniqueId}')"]`);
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