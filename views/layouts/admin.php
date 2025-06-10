<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $pageTitle ?? 'ไม่มีชื่อหน้า' ?></title>
    <!-- ลิงก์ไอคอน -->
    <link rel="icon" href="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" type="image/png">

    <!-- ลิงก์ฟอนต์ -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/font-awesome/css/all.min.css">

    <!-- ลิงก์ไฟล์ CSS -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/global.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/header.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/dashboard.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/manages.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/addBook.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/detailsUser.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/form__user.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/logs.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/footer.css">
</head>


<body>

    <?php
    require_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';
    require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/includes/convertToThaiDateTime.php';

    // สร้าง PDO
    $database = new Database();
    $db = $database->conn;

    // ✅ สร้าง Model, Service ตามลำดับ
    $userModel = new UserModel($db);
    $logModel = new LogModel($db);
    $logService = new LogService($logModel);
    $userService = new UserService($userModel, $logService);
    $userController = new UserController($userService);

    // ✅ ใช้งาน UserController ได้เลย
    $user = $userController->getAllUsers();

    if (isset($_SESSION['adminLogin'])) {
        $admin = $_SESSION['adminLogin'];
        $adminData = $userController->getAdminById($admin);

        if ($adminData['urole'] != '1') {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้!';
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    } else {
        $_SESSION['error'] = 'กรุณาเข้าสู่ระบบ!';
        header('Location: /login');
        exit;
    }
    ?>

    <?php include __DIR__ . '/../layouts/header.php'; ?>
    <section class="container">
        <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        <main class="content">
            <?php include __DIR__ . '/../' . $view . '.php'; ?>
        </main>
    </section>
    <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>

<style>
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
</script>


</html>