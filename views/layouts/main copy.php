<!DOCTYPE html>
<html lang="th">

<head>
    <!-- META Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'ระบบจัดการข้อมูลหนังสือภายในองค์กร' ?>">
    <meta name="author" content="Your Organization Name">

    <!-- Title -->
    <title><?= htmlspecialchars($pageTitle ?? 'ไม่มีชื่อหน้า') ?></title>

    <!-- Favicon -->
    <link rel="icon" href="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" type="image/png">

    <!-- Font & Icon -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/font-awesome/css/all.min.css">

    <!-- Global Styles -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/global.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/partial.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/home.css">

    <!-- Optional: Web Manifest / Theme -->
    <!-- <link rel="manifest" href="/site.webmanifest"> -->
</head>

<body>

    <?php

    $database = new Database();
    $db = $database->conn;

    $userModel = new UserModel($db);
    $bookModel = new BookModel($db);
    $logModel = new LogModel($db);
    $logService = new LogService($logModel);
    $userService = new UserService($userModel, $logService);
    $bookService = new BookService($bookModel, $logService);
    $fetchAdmin = new UserController($userService);
    $bookController = new BookController($bookService);
    $category = null;
    $search = null;

    if (isset($_SESSION['adminLogin'])) {
        $admin = $_SESSION['adminLogin'];

        $adminData = $fetchAdmin->getAdminById($admin);

        if ($adminData['urole'] === '1') {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้!';
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }

    // ตรวจสอบประเภทหนังสือจาก URL
    if (strpos($_SERVER['REQUEST_URI'], '/sarabun') !== false) {
        $category = 'สารบรรณ';
    } elseif (strpos($_SERVER['REQUEST_URI'], '/education') !== false) {
        $category = 'งานศึกษา';
    } elseif (strpos($_SERVER['REQUEST_URI'], '/printing') !== false) {
        $category = 'งานพิมพ์';
    }

    // ตรวจสอบว่ามีการค้นหาหรือไม่
    if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['search'])) {
        $search = $_GET['search'];
    }

    // ดึงข้อมูลหนังสือโดยใช้ทั้งประเภทและการค้นหา
    $book = $bookController->getBooksBySearchNCategories($category, $search);


    require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/includes/convertToThaiDateTime.php';
    ?>

    <!-- Header -->
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <!-- Main Layout -->
    <section class="container">
        <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="main-content" role="main">
            <?php include __DIR__ . '/../' . $view . '.php'; ?>
        </main>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/../layouts/footer.php'; ?>

    <!-- Optional JS -->
    <!-- <script src="<?= BASE_URL; ?>/assets/scripts/app.js" defer></script> -->
</body>

</html>