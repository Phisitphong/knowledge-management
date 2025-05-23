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
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/SharePage.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/header.php'; ?>
    <section class="container">
        <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        <main class="content">
            <?php include __DIR__ . '/../' . $view . '.php'; ?>
        </main>
    </section>
    <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>