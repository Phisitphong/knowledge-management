<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

// Create a new UserController
$database = new Database();
$db = $database->conn;

// กำหนดตัวแปรเริ่มต้น
$controller = new BookController($db);
$category = null;
$search = null;

if (isset($_SESSION['adminLogin'])) {
    $admin = $_SESSION['adminLogin'];
    $fetchAdmin = new UserController($db);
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
$book = $controller->getBooksBySearchNCategories($category, $search);
?>

<!-- Search Bar -->
<?php if ($request_uri !== '/share'): ?>
    <!-- HEADER SECTON -->
    <header class="manageHeader">
        <!-- Breadcumb -->
        <div class="breadcumb">
            <a href="<?php echo BASE_URL; ?>/dashboard" class="breadcumb-separator">
                <i class="fas fa-home"></i> หน้าหลัก
            </a>
            <?php
            $request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($request !== '/') {
                echo '<span class="breadcumb-separator">/</span>';
                echo '<a href="' . $_SERVER['REQUEST_URI'] . '" class="breadcumb-link">';
                echo '<p class="bold">' . $category . '</p>';
                echo '</a>';
            }
            ?>
        </div>
        <div class="search-bar">
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
                <?php
                $search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : "";
                ?>
                <div class="input_search">
                    <input type="search" name="search" value="<?= $search; ?>" placeholder="ค้นหา">
                    <button type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </form>
            <div class="content_area_nav">
                <div class="date" id="date"></div>
                <div class="time" id="time"></div>
            </div>
        </div>
    </header>
    <!-- END HEADER SECTON -->
<?php endif; ?>

<?php

// รับ URL ปัจจุบันและลบ base_url ออก
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = str_replace(BASE_URL, '', $request_uri);
$request_path = rtrim($request_path, '/');

if ($request_uri == '/' || $request_uri == '/sarabun' || $request_uri == '/education' || $request_uri == '/printing') {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/views/FetchBook.php';
}

?>