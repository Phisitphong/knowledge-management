<?php
require_once './core/Flash.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/includes/convertToThaiDateTime.php';

// ✅ สร้าง PDO และเรียกใช้ Controller
$database = new Database();
$db = $database->conn;

$userModel = new UserModel($db);
$logModel = new LogModel($db);
$bookModel = new BookModel($db);

$logService = new LogService($logModel);
$userService = new UserService($userModel, $logService);
$userController = new UserController($userService, $logService);

$bookService = new BookService($bookModel, $logService);
$bookController = new BookController($bookService);

// 🔒 ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['adminLogin'])) {
    $_SESSION['error'] = 'กรุณาเข้าสู่ระบบ!';
    header('Location: /login');
    exit;
}

// ✅ ตรวจสอบสิทธิ์ผู้ใช้
$admin = $_SESSION['adminLogin'];
$adminData = $userController->getAdminById($admin);

$pageTitle = $pageTitle ?? 'แดชบอร์ดผู้ดูแลระบบ';
$pageDescription = $pageDescription ?? 'จัดการระบบหลังบ้าน เช่น บัญชีผู้ใช้ หนังสือ และประวัติการใช้งาน';
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <!-- META -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="author" content="Your Admin Panel">

    <!-- TITLE -->
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- ICON -->
    <link rel="icon" href="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" type="image/png">

    <!-- FONT & ICONS -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/font-awesome/css/all.min.css">

    <!-- STYLES -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/global.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/partial.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/dashboard.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/manages.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/addBook.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/form-user.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/detailsUser.css">
    <!-- <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/logs.css"> -->
</head>

<body>
    <!-- HEADER -->
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <!-- MAIN LAYOUT -->
    <section class="container">
        <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="main-content" role="main">
            <?php include __DIR__ . '/../' . $view . '.php'; ?>
        </main>
    </section>

    <!-- FOOTER -->
    <?php include __DIR__ . '/../layouts/footer.php'; ?>


    <!-- === JAVASCRIPT === -->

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

        function showConfirmModal(userId) {
            const modal = document.getElementById('confirmModal' + userId);
            const userIdInput = document.getElementById('modal_user_id');

            if (userIdInput) {
                userIdInput.value = userId;
            }

            if (modal) {
                modal.classList.remove('hidden');
                setTimeout(() => modal.classList.add('show'), 10);
                document.body.style.overflow = 'hidden';
            }
        }

        function closeConfirmModal() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.classList.remove('show');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }, 200);
            });
        }

        // Close on outside click
        document.addEventListener('click', function (event) {
            if (event.target.classList.contains('modal')) {
                closeConfirmModal();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeConfirmModal();
            }
        });
    </script>
</body>

</html>

<!-- <style>
    .popup-alert {
        animation: fadeInDown 0.5s ease, fadeOutUp 0.5s ease 4.5s forwards;
    }

    @keyframes fadeOutUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
</style>

<script>
    setTimeout(() => {
        document.querySelectorAll('.popup-alert').forEach(alert => {
            alert.remove(); // หรือใช้ .style.display = 'none';
        });
    }, 5000);
</script> -->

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
</style> -->