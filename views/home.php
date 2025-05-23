
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?></title>

    <!-- ลิงก์ไอคอน -->
    <link rel="icon" href="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" type="image/png">

    <!-- ลิงก์ฟอนต์ -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/font-awesome/css/all.min.css">

    <!-- ลิงก์ไฟล์ CSS -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/global.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/Header.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/SharePage.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/footer.css">
</head>

<body>
    <?php echo BASE_URL; ?>
    <!-- HEADER -->
    <header>
        <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/views/layouts/header.php"; ?>
    </header>
    <!-- END OF HEADER -->

    <!-- แสดงหนังสือ -->
    <section class="container">
        <!-- ส่วนเมนูด้านข้าง -->
        <?php include_once $_SERVER['DOCUMENT_ROOT'] .  "/views/layouts/sidebar.php"; ?>
        <!-- END OF SIDEBAR -->

        <!-- ส่วนแสดงหนังสือ -->
        <main class="content">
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
                            $search = isset($_GET['searchForm']) ? htmlspecialchars($_GET['searchForm']) : "";
                            ?>
                            <div class="input_search">
                                <input type="search" name="searchForm" value="<?= $search; ?>" placeholder="ค้นหา">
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
            <?php endif; ?>
            <!-- End of Search Bar -->

            <?php
            // รับ URL ปัจจุบันและลบ base_url ออก
            $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $request_path = str_replace(BASE_URL, '', $request_uri);
            $request_path = rtrim($request_path, '/');

            if ($request_uri == '/' || $request_uri == '/sarabun' || $request_uri == '/education' || $request_uri == '/printing') {
                include_once $_SERVER['DOCUMENT_ROOT'] . '/views/FetchBook.php';
            }

            // ตรวจสอบว่าเป็นเส้นทาง "/book/{id}"
            if (preg_match('#^/book/(\d+)$#', $request_path, $matches)) {
                $_GET['id'] = $matches[1];
                include_once 'Details.php';
            }

            if ($request_uri == '/share') {
                include_once '../SharePage.php';
            }
            ?>
        </main>
    </section>

    <!-- Footer -->
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/views/layouts/footer.php"; ?>

    <!-- Script -->
    <script src="<?= BASE_URL; ?>/assets/js/script.js"></script>
    <script>
        document.getElementById("copy-btn").addEventListener("click", function() {
            var copyText = document.getElementById("share-link");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");

            var copyMessage = document.getElementById("copy-message");
            copyMessage.classList.add("show");
            setTimeout(() => {
                copyMessage.classList.remove("show");
            }, 3000);
        });
    </script>
</body>

</html>