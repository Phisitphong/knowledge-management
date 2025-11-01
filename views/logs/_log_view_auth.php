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

    <?php
    $search = $_GET['s'] ?? null;
    $action = $_GET['action'] ?? null;
    $status = $_GET['status'] ?? null;

    // เรียก Controller พร้อมพารามิเตอร์
    $controller = new LogsController($db);
    $data = $controller->getPaginatedAuthLogs($page, $search, $action, $status);

    // **เพิ่มบรรทัดนี้เพื่อกำหนดตัวแปร $logs ให้ถูกต้อง**
    $logs = $data['logs'] ?? [];

    ?>

    <!-- ======== Breadcrumb ============= -->
    <div class="breadcrumb">
        <?php
        include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
        ?>
    </div>

    <!-- ======== Filters ============= -->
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
            <select name="action" class="filter-select auto-submit">
                <option value="">ทั้งหมด</option>
                <option value="login" <?= ($_GET['action'] ?? '') === 'login' ? 'selected' : '' ?>>เข้าสู่ระบบ
                </option>
                <option value="logout" <?= ($_GET['action'] ?? '') === 'logout' ? 'selected' : '' ?>>ออกจากระบบ
                </option>
            </select>
        </div>

        <div class="filter-input">
            <label for="actionSelect" class="bold">ประเภทการดำเนินการ</label>
            <select name="status" class="filter-select auto-submit">
                <option value="">ทั้งหมด</option>
                <option value="success" <?= ($_GET['status'] ?? '') === 'success' ? 'selected' : '' ?>>สำเร็จ
                </option>
                <option value="failed" <?= ($_GET['status'] ?? '') === 'failed' ? 'selected' : '' ?>>ล้มเหลว
                </option>
            </select>
        </div>
        <div class="filter-actions">
            <button type="button" class="reset" onclick="window.location.href='/logs-auth';">
                <i class="fas fa-undo"></i> ล้างค่า
            </button>
        </div>
    </form>

    <!-- ======== Table ============= -->
    <div class="table__log">
        <?php if (!empty($logs)): ?>
            <div class="log__header">
                <span class="bold"><?= $headerTable; ?></span>
                <p class="log__count">
                    <span class="bold"><?= $data['total'] ?? 0; ?></span> รายการทั้งหมด
                </p>
            </div>
        <?php endif; ?>
        <table class="table">
            <thead class="table__log__header">
                <tr>
                    <th class="bold">วันที่/เวลา</span></th>
                    <th class="bold">ผู้ดูแลระบบ</span></th>
                    <th class="bold">การดำเนินการ</span></th>
                    <th class="bold">IP Address</span></th>
                    <th class="bold">สถานะ</span></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $index => $log): ?>
                        <tr class="log-row">
                            <td>
                                <?= FullDate($log['log_date']); ?><br>
                                <span class="log-time"><?= date('H:i:s', strtotime($log['log_date'] ?? '')) ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($log['user_id']); ?><br>
                                <?= $log['title'] . $log['firstname'] . ' ' . $log['lastname'] ?? 'ไม่พบชื่อผู้ใช้' ?>
                            </td>
                            <td>
                                <?= match (strtoupper($log['log_action'])) {
                                    'LOGIN' => '<span class="log-action log-login">เข้าสู่ระบบ</span>',
                                    'LOGOUT' => '<span class="log-action log-logout">ออกจากระบบ</span>',
                                    default => '<span class="log-action log-unknown">ไม่ระบุ</span>'
                                }; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($log['ip_address'] ?? 'ไม่ระบุ'); ?>
                            <td>
                                <?= strtoupper($log['log_status']) === 'SUCCESS' ?
                                    '<span class="status status-success">สำเร็จ</span>' :
                                    '<span class="status status-failed">ล้มเหลว</span>'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="logs__empty">
                            <i class="fas fa-circle-exclamation"></i>
                            <p class="not__found__text"><span class="bold">ไม่พบประวัติการเข้าสู่ระบบ</span class="bold">
                            </p>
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
                <a class="pagination-btn" href="/logs-auth/1<?= $querySuffix ?>">&laquo;</a>
                <a class="pagination-btn" href="/logs-auth/<?= $data['currentPage'] - 1 ?><?= $querySuffix ?>">&lsaquo;</a>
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
                    echo '<a class="' . $isActive . '" href="/logs-auth/' . $i . $querySuffix . '">' . $i . '</a>';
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
                <a class="pagination-btn" href="/logs-auth/<?= $data['currentPage'] + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
                <a class="pagination-btn" href="/logs-auth/<?= $data['totalPages'] ?><?= $querySuffix ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // ฟังก์ชันจัดการสร้าง URL แล้ว redirect
    function redirectWithCleanQuery() {
        const form = document.getElementById('logFilterForm');
        const params = new URLSearchParams();

        const search = form.querySelector('input[name="s"]').value.trim();
        const action = form.querySelector('select[name="action"]').value.trim();
        const status = form.querySelector('select[name="status"]').value.trim();

        if (search) params.append('s', search);
        if (action) params.append('action', action);
        if (status) params.append('status', status);

        const query = params.toString();
        window.location.href = '/logs-auth' + (query ? '?' + query : '');
    }

    // เมื่อกดปุ่ม submit
    document.getElementById('logFilterForm').addEventListener('submit', function (e) {
        e.preventDefault();
        redirectWithCleanQuery();
    });

    // เมื่อเปลี่ยนค่าจาก select แล้ว auto-submit
    document.querySelectorAll('.auto-submit').forEach(select => {
        select.addEventListener('change', () => {
            redirectWithCleanQuery();
        });
    });
</script>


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

    // ฟังก์ชันสำหรับ redirect เมื่อเปลี่ยนค่าใน select
    function redirectWithCleanQuery() {
        const form = document.getElementById('logFilterForm');
        const s = form.querySelector('input[name="s"]').value.trim();
        const action = form.querySelector('select[name="action"]').value;
        const status = form.querySelector('select[name="status"]').value;

        const params = new URLSearchParams();
        if (s) params.append('s', s);
        if (action) params.append('action', action);
        if (status) params.append('status', status);

        const queryString = params.toString();
        const newUrl = '/logs-auth' + (queryString ? '?' + queryString : '');
        window.location.href = newUrl;
    }

    document.querySelectorAll('.auto-submit').forEach(select => {
        select.addEventListener('change', redirectWithCleanQuery);
    });
</script>