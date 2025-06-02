<?php

$controller = new BookController($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'])) {
        // กรณีแก้ไขข้อมูล
        $id = $_POST['id'];
        $controller->deleteBook($id);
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
$book = $controller->getBooksBySearchNCategories($category, $search);
?>
<!-- Main Content -->
<section class="manageSection">
    <!-- HEADER SECTON -->
    <div class="manageHeader">
        <?php $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $breadcrumbs = [
            '/manage-books' => 'จัดการหนังสือภายในระบบ',
            '/manage-books/add' => 'เพิ่มหนังสือภายในระบบ',
            '/manage-users' => 'รายการสมาชิก',
            '/manage-users/add' => 'เพิ่มสมาชิก',
            '/logs-users' => 'ประวัติการใช้งาน',
            '/logs-books' => 'ประวัติการใช้งานหนังสือ',
        ];

        $parts = explode('/', trim($currentUrl, '/'));
        $path = '';
        $breadcrumbList = [];

        foreach ($parts as $part) {
            $path .= '/' . $part;
            if (isset($breadcrumbs[$path])) {
                $breadcrumbList[] = [
                    'url' => $path,
                    'label' => $breadcrumbs[$path]
                ];
            }
        }
        ?>

        <div class="breadcumb">
            <a href="javascript:history.back()" class="breadcumb-arrow">
                <i class="fas fa-arrow-left"></i>
            </a>

            <a href="<?= BASE_URL; ?>/dashboard" class="breadcumb-separator">
                <i class="fas fa-home"></i> <span class="text-muted">หน้าหลัก</span>
            </a>

            <?php foreach ($breadcrumbList as $index => $item): ?>
                <span class="breadcumb-separator">/</span>
                <?php if ($index === count($breadcrumbList) - 1): ?>
                    <span class="bold"><?= htmlspecialchars($item['label']); ?></span>
                <?php else: ?>
                    <a href="<?= BASE_URL . $item['url']; ?>" class="breadcumb-link">
                        <?= htmlspecialchars($item['label']); ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <a href="<?= BASE_URL; ?>/manage-books/add" class="button_add">
            <p class="bold">เพิ่มหนังสือ</p>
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

    <!-- ALERT SECTION -->
    <?php if (isset($_SESSION['successAlert']) || isset($_SESSION['errorAlert'])): ?>
        <div class="alert-container">
            <?php if (isset($_SESSION['successAlert'])): ?>
                <div class="alert success">
                    <p><?= $_SESSION['successAlert']; ?></p>
                    <button class="alert-close" onclick="closeAlert(this)">&times;</button>
                </div>
                <?php unset($_SESSION['successAlert']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['errorAlert'])): ?>
                <div class="alert error">
                    <p><?= $_SESSION['errorAlert']; ?></p>
                    <button class="alert-close" onclick="closeAlert(this)">&times;</button>
                </div>
                <?php unset($_SESSION['errorAlert']); ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <!-- END ALERT SECTION -->

    <style>
        /* Alert Container (Center Top) */
        .alert-container {
            position: fixed;
            top: 10%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            z-index: 1000;
        }

        /* Alert Box */
        .alert {
            position: relative;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 14px;
            min-width: 280px;
            max-width: 400px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            opacity: 0;
            /* 🟢 เริ่มต้นซ่อน */
            transform: translateY(-10px);
            transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
        }

        /* Success Alert */
        .alert.success {
            background: #eafaf1;
            color: #2d8659;
            border-left: 4px solid #2d8659;
        }

        /* Error Alert */
        .alert.error {
            background: #fdecea;
            color: #d9534f;
            border-left: 4px solid #d9534f;
        }

        /* Close Button */
        .alert-close {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: inherit;
        }

        /* Fade In Effect */
        .alert.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        /* Fade Out Effect */
        /* Fade Out Effect */
        .alert.fade-out {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.2s ease-in-out, transform 0.2s ease-in-out;
        }
    </style>

    <script>
        // Function to close alert manually
        function closeAlert(element) {
            const alert = element.closest(".alert"); // หาตัว container ของ alert
            if (alert && !alert.classList.contains("fade-out")) {
                alert.classList.add("fade-out"); // เพิ่ม class fade-out
                setTimeout(() => {
                    alert.style.display = "none"; // ซ่อนหลังจาก 500ms
                }, 500); // ให้เวลาสำหรับการ Fade Out
            }
        }

        // ฟังก์ชันแสดง alert และตั้งเวลา auto-hide หลังจาก 5 วินาที
        document.addEventListener("DOMContentLoaded", () => {
            setTimeout(() => {
                document.querySelectorAll(".alert").forEach(alert => {
                    alert.classList.add("fade-in"); // แสดง fade-in

                    // Auto-hide after 5s
                    setTimeout(() => closeAlert(alert.querySelector('.alert-close')), 5000); // ปิดหลัง 5 วินาที
                });
            }, 300); // 🕒 หน่วง 300ms ก่อน Fade In
        });
    </script>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr class="tr__header">
                    <th class="bold tr__booktitle">ชื่อรายการ</th>
                    <th class="bold tr__categories">หมวดหมู่</th>
                    <th class="bold tr__status">สถานะ</th>
                    <th class="bold tr__action">การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($book)): ?>
                    <?php foreach ($book as $key => $value): ?>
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
                            <td class="td__status">
                                <div>
                                    <?php if ($value['status'] == 'publish'): ?>
                                        <span class="badge__publish">เผยแพร่</span>
                                    <?php elseif ($value['status'] == 'unpublish'): ?>
                                        <span class="badge__unpublish">ไม่เผยแพร่</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="td__action">
                                <div class="actions-buttons">
                                    <div class="tooltip">
                                        <span class="tooltip-text">ดูรายละเอียด</span>
                                        <a href="/manage-books/view/<?= $value['book_id']; ?>" class="btn__view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                    <div class="tooltip">
                                        <span class="tooltip-text">แก้ไขข้อมูล</span>
                                        <a href="/manage-books/edit/<?= $value['book_id']; ?>" class="btn__edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST"
                                        class="delete-form">
                                        <div class="tooltip">
                                            <span class="tooltip-text">ลบหนังสือ</span>
                                            <span type="button" class="btn__delete" data-modal="<?= $value['id']; ?>"
                                                onclick="toggleDropdown(this)">
                                                <i class="fas fa-trash"></i>
                                            </span>
                                        </div>

                                        <!-- Dropdown Menu -->
                                        <div class="dropdown-menu">
                                            <a href="/manage-users/view/<?= $value['id']; ?>" class="dropdown-item">
                                                <i class="fas fa-eye"></i> ดูรายละเอียด
                                            </a>
                                            <a href="/manage-users/edit/<?= $value['id']; ?>" class="dropdown-item">
                                                <i class="fas fa-edit"></i> แก้ไขข้อมูล
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <div class="dropdown-item danger" onclick="showConfirmDialog(<?= $value['id']; ?>)">
                                                <i class="fas fa-trash"></i> ลบบัญชี
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- เมื่อไม่มีค่าหนังสือในระบบ -->
                    <tr>
                        <td colspan="4" class="not__found">
                            <i class="fas fa-exclamation-circle"></i>
                            <p class="not__found__text bold">ไม่พบข้อมูลหนังสือภายในระบบ</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- การแบ่งหน้า pagination -->
    <!-- <div class="pagination">
        <a href="#"><i class="fas fa-angle-double-left"></i></a>
        <a href="#"><i class="fas fa-angle-left"></i></a>
        <a href="#" class="active">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#"><i class="fas fa-angle-right"></i></a>
        <a href="#"><i class="fas fa-angle-double-right"></i></a>
    </div> -->

    <div class="dialog-overlay" id="dialog-overlay"></div>
</section>