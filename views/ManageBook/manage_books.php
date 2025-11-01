<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['book_id'])) {
        // กรณีแก้ไขข้อมูล
        $id = $_POST['book_id'];
        $bookController->deleteBook($id);
    } else {
        echo 'ไม่มีข้อมูล';
    }
}

// กำหนดตัวแปรเริ่มต้น
$category = null;
$search = null;

// ตรวจสอบประเภทหนังสือจาก URL
if (strpos($_SERVER['REQUEST_URI'], '/manage-books/sarabun') !== false) {
    $category = 'สารบรรณ';
} elseif (strpos($_SERVER['REQUEST_URI'], '/manage-books/educate') !== false) {
    $category = 'งานศึกษา';
} elseif (strpos($_SERVER['REQUEST_URI'], '/manage-books/printer') !== false) {
    $category = 'งานพิมพ์';
}

// ตรวจสอบว่ามีการค้นหาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['searchForm'])) {
    $search = $_GET['searchForm'];
}

// ดึงข้อมูลหนังสือโดยใช้ทั้งประเภทและการค้นหา
$data = $bookController->getPaginatedBooks($page, $search, $category);
$books = $data['books'];
// กำหนดหัวข้อของตาราง
$headerTable = 'รายการหนังสือทั้งหมด';
?>

<!-- Alert -->
<?php require_once './core/Flash.php'; ?>

<!-- Alert -->
<?php if (Flash::has('success')): ?>
    <div class="popup-alert success">
        <i class="fa-regular fa-circle-check"></i>
        <span><?= Flash::get('success') ?></span>
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>
<?php if (Flash::has('error')): ?>
    <div class="popup-alert error">
        <i class="fa-regular fa-circle-xmark"></i>
        <span><?= Flash::get('error') ?></span>
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>

<!-- Main Content -->
<section class="manage-section">
    <div class="manage-header">
        <?php
        include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
        ?>
        <a href="<?= BASE_URL; ?>/manage-books/add" class="button_add">
            <p class="bold">เพิ่มหนังสือ</p>
        </a>
    </div>

    <!-- Categories N Search -->
    <div class="filters-section">
        <?php $currentURL = $_SERVER['REQUEST_URI']; ?>
        <form method="GET" class="filters-form">
            <div class="filter-input">
                <?php $search = isset($_GET['searchForm']) ? $_GET['searchForm'] : ''; ?>
                <label for="searchInput" class="bold">ค้นหา</label>
                <div class="filterSearch">
                    <div class="filter-search"><input type="search" name="searchForm"
                            value="<?= htmlspecialchars($search); ?>" placeholder="ค้นหา">
                    </div>
                    <button type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
        <div class="categories-section">
            <label for="" class="bold">ประเภทหนังสือ</label>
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
        </div>
    </div>

    <div class="table-management">
        <?php if (!empty($books)): ?>
            <div class="table-header">
                <span class="bold"><?= $headerTable; ?></span></h2>
                <p class="log__count"><span class="bold"><?= count($books); ?></span> รายการ</p>
            </div>
        <?php endif; ?>
        <table class="table">
            <thead>
                <tr class="tr-header">
                    <th><span class="bold">ชื่อรายการ</span></th>
                    <th><span class="bold">หมวดหมู่</span></th>
                    <th><span class="bold">สถานะ</span></th>
                    <th><span class="bold">การจัดการ</span></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $key => $value): ?>
                        <tr>
                            <td class="tr__booktitle">
                                <div class="book_title">
                                    <div class="book_thumbnail">
                                        <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $value['img']; ?>"
                                            alt="Book Thumbnail">
                                    </div>
                                    <div class="book_title_text">
                                        <span class="bold">
                                            <?= $value['book_name']; ?>
                                        </span>
                                        <div class="book_subtitle">
                                            สังกัด <span class="bold"><?= $value['department']; ?></span>
                                            จำนวน<span class="bold"> <?= $value['pages']; ?></span> หน้า
                                            ปีงบประมาณ <span class="bold"><?= $value['fiscal_year']; ?></span>
                                            เผยแพร่เมื่อ <span class="bold"><?= ShortDate($value['published']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="td__categories">
                                <div class="categories-badge">
                                    <span class="category-badge"><?= $value['category']; ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="badge-status">
                                    <?php if ($value['status'] == 'publish'): ?>
                                        <span class="status badge__publish">เผยแพร่</span>
                                    <?php elseif ($value['status'] == 'unpublish'): ?>
                                        <span class="badge__unpublish">ไม่เผยแพร่</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <div class="tooltip">
                                        <span class="tooltip-text">ดูรายละเอียด</span>
                                        <a href="/manage-books/details/<?= $value['book_id']; ?>" class="btn__view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                    <div class="tooltip">
                                        <span class="tooltip-text">แก้ไขข้อมูล</span>
                                        <a href="/manage-books/edit/<?= $value['book_id']; ?>" class="btn__edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                    <div class="tooltip">
                                        <span class="tooltip-text">ลบข้อมูล</span>
                                        <span class="btn__delete" onclick="showConfirmModal(<?= $value['book_id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <div class="modal hidden" id="confirmModal<?= $value['book_id']; ?>">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <i class="fa-solid fa-exclamation text-red-500 text-3xl"></i>
                                    <h2>ยืนยันการลบข้อมูล</h2>
                                </div>
                                <div class="modal-actions">
                                    <form method="POST" action="<?php $_SERVER['PHP_SELF'] ?>">
                                        <input type="hidden" name="book_id" id="modal_user_id_<?= $value['book_id']; ?>"
                                            value="<?= $value['book_id']; ?>">
                                        <button type="submit" name="confirm" class="btn-confirm">ยืนยัน</button>
                                    </form>
                                    <button class="btn-cancel" onclick="closeConfirmModal()">ยกเลิก</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="not__found">
                            <i class="fas fa-exclamation-circle"></i>
                            <p class="not__found__text bold">ไม่พบข้อมูลหนังสือภายในระบบ</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="logs__footer">
                        <?php if ($data['totalPages'] > 0): ?>
                            <span class="pagination-info">
                                หน้า <?= $data['currentPage']; ?> จาก <?= $data['totalPages']; ?>
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tfoot>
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

            <!-- ลูปสร้างเลขหน้า -->
            <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                <?php $isActive = ((int) $i === (int) $data['currentPage']) ? 'active' : ''; ?>
                <a href="/logs-auth/<?= $i ?><?= $querySuffix ?>" class="<?= $isActive ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <!-- ปุ่มไปหน้าถัดไปและสุดท้าย -->
            <?php if ($data['currentPage'] < $data['totalPages']): ?>
                <a class="pagination-btn" href="/logs-auth/<?= $data['currentPage'] + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
                <a class="pagination-btn" href="/logs-auth/<?= $data['totalPages'] ?><?= $querySuffix ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>