<?php
// ================================
// ✅ Manage Users Page (Refactor)
// ================================

// Handle Delete Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['user_id'])) {
        $id = $_POST['user_id'];
        $action_by = $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname'];
        $userController->deleteUser($id, $action_by);
    } else {
        echo 'ไม่มีข้อมูล';
    }
}

// ================================
// Filters (GET)
// ================================
$search = $_GET['searchForm'] ?? null;
$type = $_GET['type'] ?? null;
$status = $_GET['status'] ?? null;

// ================================
// Fetch Data (Controller)
// ================================
$data = $userController->getPaginatedUser($page, $search, $type);

$users = $data['users'] ?? [];
$currentPage = $data['currentPage'] ?? 1;
$totalPages = $data['totalPages'] ?? 1;
$totalRecords = $data['totalRecords'] ?? 0;

$headerTable = 'รายชื่อผู้ดูแลระบบ';
$currentURL = $_SERVER['REQUEST_URI'];

?>

<div class="manage-section">
    <!-- ============ HEADER ============ -->
    <div class="manage-header">
        <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php'; ?>
        <a href="<?= BASE_URL; ?>/manage-users/add" class="button_add">
            <p class="bold">เพิ่มบัญชีผู้ดูแล</p>
        </a>
    </div>
    <!-- ============ FILTERS ============ -->
    <div class="filters-section">
        <form method="GET" class="filters-form">
            <div class="filter-input">
                <label for="searchInput" class="bold">ค้นหา</label>
                <div class="filterSearch">
                    <div class="filter-search">
                        <input id="searchInput" type="search" name="searchForm" placeholder="ชื่อ - นามสกุลผู้ดูแลระบบ"
                            value="<?= htmlspecialchars($_GET['searchForm'] ?? ''); ?>" />
                    </div>
                    <button type="submit" class="filter-search__btn">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
        <div class="categories-section">
            <label class="bold">ประเภทบัญชี</label>
            <div class="categories">
                <?php
                // เก็บค่า GET เดิมไว้
                $currentQuery = $_GET;
                $currentType = $_GET['type'] ?? '';
                ?>

                <a href="?<?= http_build_query(array_diff_key($currentQuery, ['type' => ''])); ?>"
                    class="categories-link <?= $currentType === '' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> ทั้งหมด
                </a>
                <a href="?<?= http_build_query(array_merge($currentQuery, ['type' => 'full'])); ?>"
                    class="categories-link <?= $currentType === 'full' ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i> บัญชีเต็มรูปแบบ
                </a>
                <a href="?<?= http_build_query(array_merge($currentQuery, ['type' => 'limit'])); ?>"
                    class="categories-link <?= $currentType === 'limit' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i> เข้าถึงเฉพาะหนังสือ
                </a>
            </div>
        </div>
        <div class="categories-section">
            <label>สถานะบัญชี</label>
            <div class="categories">
                <?php
                $currentStatus = $_GET['status'] ?? '';
                ?>
                <a href="?<?= http_build_query(array_diff_key($currentQuery, ['status' => ''])); ?>"
                    class="categories-link <?= $currentStatus === '' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> ทั้งหมด
                </a>
                <a href="?<?= http_build_query(array_merge($currentQuery, ['status' => 'available'])); ?>"
                    class="categories-link <?= $currentStatus === 'available' ? 'active' : ''; ?>">
                    <i class="fas fa-circle-check"></i> พร้อมใช้งาน
                </a>
                <a href="?<?= http_build_query(array_merge($currentQuery, ['status' => 'suspended'])); ?>"
                    class="categories-link <?= $currentStatus === 'suspended' ? 'active' : ''; ?>">
                    <i class="fas fa-ban"></i> ระงับบัญชี
                </a>
            </div>
        </div>
    </div>

    <!-- ============ USER TABLE ============ -->
    <div class="table-management">
        <?php if (!empty($users)): ?>
            <div class="table-header">
                <span class="bold"><?= $headerTable; ?></span>
                <p class="log-count"><span class="bold"><?= count($users); ?></span> รายการ</p>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr class="tr-header">
                    <th class="bold">ข้อมูลผู้ดูแลระบบ</th>
                    <th class="bold">ประเภท</th>
                    <th class="bold">สถานะ</th>
                    <th class="bold">จัดการ</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $value): ?>
                        <tr>
                            <!-- ✅ ข้อมูลผู้ดูแล -->
                            <td>
                                <div class="member-info">
                                    <div class="member-details">
                                        <span class="member-name bold">
                                            <?= htmlspecialchars($value['title'] . $value['firstname'] . ' ' . $value['lastname']); ?>
                                        </span>
                                        <span> (<?= htmlspecialchars($value['user_id']); ?>)</span>
                                    </div>
                                </div>
                            </td>

                            <!-- ✅ ประเภท -->
                            <td>
                                <div class="badge-status">
                                    <span class="status <?= $value['urole'] === '1' ? 'status-admin' : 'status-user' ?>">
                                        <i class="<?= $value['urole'] === '1' ? 'fas fa-user-shield' : 'fas fa-book' ?>"></i>
                                        <?= $value['urole'] === '1' ? 'บัญชีเต็มรูปแบบ' : 'บัญชีเข้าถึงแค่การจัดการหนังสือ' ?>
                                    </span>
                                </div>
                            </td>

                            <!-- ✅ สถานะ -->
                            <td>
                                <div class="badge-status">
                                    <span class="status <?= $value['status'] === '1' ? 'status-online' : 'status-suspended' ?>">
                                        <i class="<?= $value['status'] === '1' ? 'fas fa-circle-check' : 'fas fa-ban' ?>"></i>
                                        <?= $value['status'] === '1' ? 'พร้อมใช้งาน' : 'ระงับบัญชี'; ?>
                                    </span>
                                </div>
                            </td>

                            <td class="actions-cell">
                                <div class="actions-cell">
                                    <div class="tooltip">
                                        <span class="tooltip-text">ดูรายละเอียด</span>
                                        <a href="/manage-users/view/<?= $value['user_id']; ?>" class="btn__view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                    <div class="tooltip">
                                        <span class="tooltip-text">แก้ไขข้อมูล</span>
                                        <a href="/manage-users/edit/<?= $value['user_id']; ?>" class="btn__edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                    <div class="tooltip">
                                        <span class="tooltip-text">ลบข้อมูล</span>
                                        <span class="btn__delete" onclick="showConfirmModal(<?= $value['user_id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- ✅ Modal ยืนยันการลบ -->
                        <div class="modal hidden" id="confirmModal<?= $value['user_id']; ?>">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <i class="fa-solid fa-exclamation text-red-500 text-3xl"></i>
                                    <h2>ยืนยันการลบข้อมูล</h2>
                                </div>
                                <div class="modal-actions">
                                    <form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($value['user_id']); ?>">
                                        <button type="submit" name="confirm" class="btn-confirm">ยืนยัน</button>
                                    </form>
                                    <button class="btn-cancel" onclick="closeConfirmModal()">ยกเลิก</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">ไม่มีข้อมูลสมาชิก</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="logs-footer">
                        <?php if ($totalPages > 0): ?>
                            <span class="pagination-info">
                                หน้า <?= $currentPage; ?> จาก <?= $totalPages; ?>
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- ============ PAGINATION ============ -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php
            $queryString = http_build_query([]);
            $querySuffix = $queryString ? '?' . $queryString : '';
            ?>
            <?php if ($currentPage > 1): ?>
                <a class="pagination-btn" href="/manage-users/1<?= $querySuffix ?>">&laquo;</a>
                <a class="pagination-btn" href="/manage-users/<?= $currentPage - 1 ?><?= $querySuffix ?>">&lsaquo;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $isActive = ($i === $currentPage) ? 'active' : ''; ?>
                <a href="/manage-users/<?= $i ?><?= $querySuffix ?>" class="<?= $isActive ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a class="pagination-btn" href="/manage-users/<?= $currentPage + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
                <a class="pagination-btn" href="/manage-users/<?= $totalPages ?><?= $querySuffix ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>