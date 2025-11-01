<div class="log-container">

    <?php
    // ✅ สร้าง query string รวมค่ากรองที่ไม่ว่าง
    $queryParams = [];

    if (!empty($data['search'])) {
        $queryParams['s'] = $data['search'];
    }
    if (!empty($data['action'])) {
        $queryParams['action'] = $data['action'];
    }
    if (!empty($data['status'])) {
        $queryParams['status'] = $data['status'];
    }

    $queryString = http_build_query($queryParams);
    $querySuffix = $queryString ? '?' . $queryString : '';
    ?>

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
        $startDate = $data['startDate'] ?? ($_GET['start_date'] ?? '');
        $endDate = $data['endDate'] ?? ($_GET['end_date'] ?? '');
        $search = $data['search'] ?? ($_GET['s'] ?? '');
        $action = $data['action'] ?? ($_GET['action'] ?? '');

        // เรียก Controller พร้อมพารามิเตอร์
        $controller = new LogsController($db);

        $data = $controller->getPaginatedUserLogs($page, $search, $action, $startDate, $endDate);

        $logs = $data['logs'] ?? [];

        ?>

        <form id="logFilterForm" class="filter-form">
            <div class="filter-input">
                <label for="searchInput" class="bold">ค้นหา</label>
                <div class="filterSearch">
                    <div class="filter-search">
                        <input id="searchInput" type="search" name="s" placeholder="ชื่อ - นามสกุลผู้ดูแลระบบ"
                            value="<?= htmlspecialchars($_GET['s'] ?? '') ?>" />
                    </div>
                    <button type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </div>

            <div class="filter-input">
                <label for="actionSelect" class="bold">ประเภทการดำเนินการ</label>
                <select id="actionSelect" name="action" class="auto-submit">
                    <option value="">ทั้งหมด</option>
                    <option value="create" <?= ($_GET['action'] ?? '') === 'create' ? 'selected' : '' ?>>สร้างบัญชี
                    </option>
                    <option value="update" <?= ($_GET['action'] ?? '') === 'update' ? 'selected' : '' ?>>แก้ไขบัญชี
                    </option>
                    <option value="delete" <?= ($_GET['action'] ?? '') === 'delete' ? 'selected' : '' ?>>ลบบัญชี</option>
                </select>
            </div>

            <div class="filter-input">
                <label for="startDateInput" class="bold">วันเริ่มต้น</label>
                <input id="startDateInput" type="date" name="start_date" class="auto-submit"
                    value="<?= htmlspecialchars($startDate ?? '') ?>">
            </div>
            <div class="filter-input">
                <label for="endDateInput" class="bold">วันสิ้นสุด</label>
                <input id="endDateInput" type="date" name="end_date" class="auto-submit"
                    value="<?= htmlspecialchars($endDate ?? '') ?>">
            </div>

            <div class="filter-actions">
                <button type="button" class="reset" onclick="window.location.href='/logs-books';">
                    <i class="fas fa-undo"></i> ล้างค่า
                </button>
            </div>
        </form>
    </div>

    <!-- ======= TABLE ============= -->
    <div class="table__log">
        <?php if (!empty($logs)): ?>
            <div class="log__header">
                <span class="bold"><?= $headerTable; ?></span>
                <p class="log__count"><span class="bold"><?= count($logs); ?></span> รายการ</p>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead class="table__log__header">
                <tr>
                    <th class="bold">วันที่/เวลา</th>
                    <th class="bold">ผู้ดูแลระบบ</th>
                    <th class="bold">การดำเนินการ</th>
                    <th class="bold">ข้อมูลการดำเนินการ</th>
                    <th class="bold">รายละเอียดการเปลี่ยนแปลง</th>
                </tr>
            </thead>
            <tbody id="logTableBody">
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $index => $log):
                        $newData = json_decode($log['log_newdetails'], true);
                        $oldData = json_decode($log['log_details'], true);

                        // ถ้า $newData มี key 'new_data' → ดึงออกมาให้เหลือ flat
                        if (isset($newData['new_data'])) {
                            $newData = $newData['new_data'];
                        }
                        if (isset($oldData['old_data'])) {
                            $oldData = $oldData['old_data'];
                        }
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
                                    <div class="admin-name">
                                        <?= htmlspecialchars($log['action_by'] ?? 'ไม่ระบุ') ?>
                                    </div>
                                </div>
                            </td>
                            </td>
                            <td>
                                <?= match (strtoupper($log['log_action'])) {
                                    'CREATE' => '<span class="status status-create">สร้างบัญชี</span>',
                                    'UPDATE' => '<span class="status status-update">อัปเดตบัญชี</span>',
                                    'DELETE' => '<span class="status status-delete">ลบบัญชี</span>',
                                    default => '<span class="status">' . htmlspecialchars($log['log_action']) . '</span>',
                                }; ?>
                            </td>
                            <td>
                                <div class="book-info">
                                    <div>
                                        <?= htmlspecialchars($newData['title'] ?? $oldData['title'] ?? '') ?>
                                        <?= htmlspecialchars($newData['firstname'] ?? $oldData['firstname'] ?? '') ?>
                                        <?= htmlspecialchars($newData['lastname'] ?? $oldData['lastname'] ?? '') ?>
                                    </div>
                                    <div class="book-details">
                                        <div class="book-meta">
                                            <span class="book-pages">username :
                                                <?= htmlspecialchars($newData['username'] ?? $oldData['username'] ?? '') ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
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
                                                        <?php elseif ($key === 'status'): ?>
                                                            <?php
                                                            $oldRole = intval($oldValue) === 1 ? 'ใช้งาน' : 'ระงับ';
                                                            $newRole = intval($newData[$key]) === 1 ? 'ใช้งาน' : 'ระงับ';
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
            <?php if (!empty($logs)): ?>
                <tfoot>
                    <tr>
                        <td colspan="5" class="logs__footer">
                            <!-- แสดงข้อมูลจำนวนหน้า -->
                            <span class="pagination-info">
                                หน้า <?= $data['currentPage']; ?> จาก <?= $data['totalPages']; ?>
                            </span>
                        </td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
    <!-- Pagination -->
    <?php if ($data['totalPages'] > 1): ?>
        <div class="pagination">
            <!-- ปุ่มไปหน้าแรกและก่อนหน้า -->
            <?php if ($data['currentPage'] > 1): ?>
                <a class="pagination-btn" href="/logs-users/1<?= $querySuffix ?>">&laquo;</a>
                <a class="pagination-btn" href="/logs-users/<?= $data['currentPage'] - 1 ?><?= $querySuffix ?>">&lsaquo;</a>
            <?php endif; ?>

            <?php
            $total = $data['totalPages'];
            $current = $data['currentPage'];
            $range = 2; // จำนวนหน้าที่จะแสดงซ้าย/ขวา
            $ellipsisShownLeft = false;
            $ellipsisShownRight = false;

            for ($i = 1; $i <= $total; $i++) {
                // เงื่อนไข: หน้าแรก/สุดท้าย หรืออยู่ในช่วงใกล้ currentPage
                if ($i == 1 || $i == $total || ($i >= $current - $range && $i <= $current + $range)) {
                    $isActive = ($i == $current) ? 'active' : 'pagination-btn';
                    echo '<a class="' . $isActive . '" href="/logs-users/' . $i . $querySuffix . '">' . $i . '</a>';
                } elseif ($i < $current - $range && !$ellipsisShownLeft && $i > 1) {
                    echo '<span class="pagination-ellipsis">…</span>';
                    $ellipsisShownLeft = true;
                } elseif ($i > $current + $range && !$ellipsisShownRight && $i < $total) {
                    echo '<span class="pagination-ellipsis">…</span>';
                    $ellipsisShownRight = true;
                }
            }
            ?>

            <!-- ปุ่มไปหน้าถัดไปและสุดท้าย -->
            <?php if ($data['currentPage'] < $data['totalPages']): ?>
                <a class="pagination-btn" href="/logs-users/<?= $data['currentPage'] + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
                <a class="pagination-btn" href="/logs-users/<?= $data['totalPages'] ?><?= $querySuffix ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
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