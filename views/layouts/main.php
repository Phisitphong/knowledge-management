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
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/manages.css">

    <!-- Optional: Web Manifest / Theme -->
    <!-- <link rel="manifest" href="/site.webmanifest"> -->
</head>

<body>

    <?php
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