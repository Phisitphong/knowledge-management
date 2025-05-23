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
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/manages-test.css">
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

    // Create a new UserController
    $database = new Database();
    $db = $database->conn;

    $controller = new AuthController($db);
    $controller->checkUser();

    $fetchUser = new UserController($db);
    $user = $fetchUser->getAllUsers();

    if (isset($_SESSION['adminLogin'])) {
        $admin = $_SESSION['adminLogin'];
        $fetchAdmin = new UserController($db);
        $adminData = $fetchAdmin->getAdminById($admin);

        if ($adminData['urole'] != '1') {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้!';
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        if ($adminData['urole'] == '1') {
            $fetchAdmin = new UserController($db);
            $adminData = $fetchAdmin->getAdminById($admin);
        }
    } else {
        $_SESSION['error'] = 'กรุณาเข้าสู่ระบบ!';
        header('Location: /login');
        exit;
    }
    ?>

    <?php

    ob_start();

    require_once './assets/config/config.php';
    require_once './assets/config/database.php';
    require_once './assets/includes/convertToThaiDateTime.php';
    require_once './controllers/AuthController.php';
    require_once './controllers/UserController.php';
    require_once './controllers/BookController.php';
    require_once './controllers/LogsController.php';

    // Create a new UserController
    $database = new Database();
    $db = $database->conn;

    $controller = new AuthController($db);
    $controller->checkUser();

    $fetchUser = new UserController($db);
    $user = $fetchUser->getAllUsers();

    if (isset($_SESSION['adminLogin'])) {
        $admin = $_SESSION['adminLogin'];
        $fetchAdmin = new UserController($db);
        $adminData = $fetchAdmin->getAdminById($admin);

        if ($adminData['urole'] != '1') {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้!';
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        if ($adminData['urole'] == '1') {
            $fetchAdmin = new UserController($db);
            $adminData = $fetchAdmin->getAdminById($admin);
        }
    } else {
        $_SESSION['error'] = 'กรุณาเข้าสู่ระบบ!';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    $fetchBook = new BookController($db);
    $book = $fetchBook->getAllBooks();

    // $fetchBook = new AdminController($db);
    // $book = $fetchBook->getAllBook();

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