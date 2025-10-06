<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id'])) {
        // กรณีแก้ไขข้อมูล
        $id = $_POST['user_id'];

        $action_by = $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname'];

        $userController->deleteUser($id, $action_by);
    } else {
        echo 'ไม่มีข้อมูล';
    }
}

// ดึงข้อมูลหนังสือโดยใช้ทั้งประเภทและการค้นหา
$search = $_GET['s'] ?? null;

$data = $userController->getPaginatedUser($page);

// 3. แยกตัวแปรออกมาใช้ใน view
$users = $data['users'] ?? [];
$currentPage = $data['currentPage'] ?? 1;
$totalPages = $data['totalPages'] ?? 1;
$totalRecords = $data['totalRecords'] ?? 0;

$headerTable = 'รายชื่อผู้ดูแลระบบ';
?>

<div class="manageSection">
    <!-- HEADER SECTON -->
    <div class="manageHeader">
        <?php
        include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
        ?>
        <a href="<?php echo BASE_URL; ?>/manage-users/add" class="button_add">
            <p class="bold">เพิ่มบัญชีผู้ดูแล</p>
        </a>
    </div>

    <!-- Categories N Search -->
    <div class="CategoriesNSearch">
        <?php $currentURL = $_SERVER['REQUEST_URI']; ?>
        <!-- Categories -->
        <div class="categories">
            <a href="<?= BASE_URL; ?>/manage-books"
                class="categories-link <?= ($currentURL == '/manage-books') ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> ทั้งหมด
            </a>
            <a href="<?= BASE_URL; ?>/manage-books/sarabun<?= !empty($_GET) ? '?' . http_build_query($_GET) : ''; ?>"
                class="categories-link <?= strpos($currentURL, '/manage-books/sarabun') !== false ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> สารบรรณ
            </a>
            <a href="<?= BASE_URL; ?>/manage-books/educate<?= !empty($_GET) ? '?' . http_build_query($_GET) : ''; ?>"
                class="categories-link <?= strpos($currentURL, '/manage-books/educate') !== false ? 'active' : ''; ?>">
                <i class="fas fa-laptop"></i> งานศึกษา
            </a>
            <a href="<?= BASE_URL; ?>/manage-books/printer<?= !empty($_GET) ? '?' . http_build_query($_GET) : ''; ?>"
                class="categories-link <?= strpos($currentURL, '/manage-books/printer') !== false ? 'active' : ''; ?>">
                <i class="fas fa-print"></i> งานพิมพ์
            </a>
        </div>

        <!-- Search -->
        <div class="search">
            <form method="GET">
                <?php $search = isset($_GET['searchForm']) ? $_GET['searchForm'] : ''; ?>
                <div class="inputSearch">
                    <input type="search" name="searchForm" value="<?= htmlspecialchars($search); ?>"
                        placeholder="ค้นหา">
                    <button type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ตารางรายชื่อ -->
    <div class="table-management">
        <?php if (!empty($user)): ?>
            <div class="table-header">
                <span class="bold"><?= $headerTable; ?></span></h2>
                <p class="log__count"><span class="bold"><?= count($user); ?></span> รายการ</p>
            </div>
        <?php endif; ?>
        <table class="table">
            <thead>
                <tr class="tr__header">
                    <th class="bold">ข้อมูลผู้ดูแลระบบ</th>
                    <th class="bold">ประเภท</th>
                    <th class="bold">สถานะ</th>
                    <th class="bold">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $key => $value): ?>
                        <tr>
                            <td>
                                <div class="member-info">
                                    <div class="member-details">
                                        <span class="member-name bold">
                                            <?= htmlspecialchars($value['title'] . $value['firstname'] . ' ' . $value['lastname']); ?>
                                        </span>
                                        <span> (<?= $value['user_id']; ?>)</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="badge-status">
                                    <span class="<?= $value['urole'] === '1' ? 'status-admin' : 'status-user' ?>">
                                        <i class="<?= $value['urole'] === '1' ? 'fas fa-user-shield' : 'fas fa-book' ?>"></i>
                                        <?= $value['urole'] === '1' ? 'บัญชีเต็มรูปแบบ' : 'บัญชีเข้าถึงแค่การจัดการหนังสือ' ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="badge-status">
                                    <span class="<?= $value['status'] === '1' ? 'status-online' : 'status-suspended' ?>">
                                        <i class="<?= $value['status'] === '1' ? 'fas fa-circle-check' : 'fas fa-ban' ?>"></i>
                                        <?= $value['status'] === '1' ? 'พร้อมใช้งาน' : 'ระงับบัญชี'; ?>
                                    </span>
                                </div>
                            </td>
                            <td class="actions-cell">
                                <a href="/manage-users/view/<?= $value['user_id']; ?>" class="btn__view" title="ดูรายละเอียด">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="/manage-users/edit/<?= $value['user_id']; ?>" class="btn__edit" title="แก้ไขข้อมูล">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <span class="btn__delete" onclick="showConfirmModal(<?= $value['user_id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </span>
                            </td>

                            <div class="modal hidden" id="confirmModal<?= $value['user_id']; ?>">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <i class="fa-solid fa-exclamation text-red-500 text-3xl"></i>
                                        <h2>ยืนยันการลบข้อมูล</h2>
                                    </div>
                                    <div class="modal-actions">
                                        <form method="POST" action="<?php $_SERVER['PHP_SELF'] ?>">
                                            <input type="hidden" name="user_id" id="modal_user_id_<?= $value['user_id']; ?>"
                                                value="<?= $value['user_id']; ?>">
                                            <button type="submit" name="confirm" class="btn-confirm">ยืนยัน</button>
                                        </form>
                                        <button class="btn-cancel" onclick="closeConfirmModal()">ยกเลิก</button>
                                    </div>
                                </div>
                            </div>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">ไม่มีข้อมูลสมาชิก</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="logs__footer">
                        <!-- แสดงข้อมูลจำนวนหน้า -->
                        <?php if ($data['totalPages'] > 0): ?>
                            <span class="pagination-info">
                                หน้า <?= $data['currentPage']; ?> จาก <?= $data['totalPages']; ?>
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Pagination -->
        <?php if ($data['totalPages'] > 1): ?>
            <div class="pagination">

                <?php
                $queryParams = [];
                $queryString = http_build_query($queryParams);
                $querySuffix = $queryString ? '?' . $queryString : '';
                ?>

                <!-- ปุ่มไปหน้าแรกและก่อนหน้า -->
                <?php if ($data['currentPage'] > 1): ?>
                    <a class="pagination-btn" href="/manage-users/1<?= $querySuffix ?>">&laquo;</a>
                    <a class="pagination-btn"
                        href="/manage-users/<?= $data['currentPage'] - 1 ?><?= $querySuffix ?>">&lsaquo;</a>
                <?php endif; ?>

                <!-- ลูปสร้างเลขหน้า -->
                <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                    <?php $isActive = ((int) $i === (int) $data['currentPage']) ? 'active' : ''; ?>
                    <a href="/manage-users/<?= $i ?><?= $querySuffix ?>" class="<?= $isActive ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <!-- ปุ่มไปหน้าถัดไปและสุดท้าย -->
                <?php if ($data['currentPage'] < $data['totalPages']): ?>
                    <a class="pagination-btn"
                        href="/manage-users/<?= $data['currentPage'] + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
                    <a class="pagination-btn" href="/manage-users/<?= $data['totalPages'] ?><?= $querySuffix ?>">&raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>