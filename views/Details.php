<?php
if (isset($_GET['id'])) {
    // ดึงข้อมูลผู้ใช้มาแสดงในฟอร์มสำหรับแก้ไข
    $controller = new BookController($db);
    $bookId = $_GET['id'];
    $bookData = $controller->getBookById($bookId);
    $addCount = $controller->addCount($bookId);
}

if (!$bookData) {
    echo "<script>window.location.href = 'BASE_URL';</script>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookID = $_POST['bookID'];
    $pdfFile = $_POST['pdfFile'];

    // ตรวจสอบว่าไฟล์มีอยู่จริงในเซิร์ฟเวอร์หรือไม่
    $filePath = 'assets/uploads/pdf/' . $pdfFile;

    if (file_exists($filePath)) {
        // เริ่มต้นการดาวน์โหลด
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($pdfFile) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        echo "ไม่พบไฟล์ที่ต้องการดาวน์โหลด.";
    }
}

//  
?>

<div class="contentByID">
    <div class="detailBook">
        <div class="section-image">
            <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>" alt="ชื่อหนังสือ">
        </div>
        <div class="info">
            <h1 class="info-title" id="bold"><?= $bookData['book_name'] ?></h1>
            <ul class="info-list">
                <li class="info-item">
                    <i class="fa-solid fa-file-lines info-icon"></i>
                    <span>จำนวนหน้า: <?= $bookData['pages'] ?> หน้า</span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-calendar-check info-icon"></i>
                    <span>ปีงบประมาณ: <?= $bookData['fiscal_year'] ?></span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-folder-tree info-icon"></i>
                    <span>หมวดหมู่: <?= $bookData['category'] ?></span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-users info-icon"></i>
                    <span>แผนก: <?= $bookData['department'] ?></span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-calendar-day info-icon"></i>
                    <span>วันที่เผยแพร่: <?= ShortDate($bookData['published']) ?></span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-eye info-icon"></i>
                    <span>จำนวนผู้เข้าชม: <?= number_format($bookData['views']) ?> ครั้ง</span>
                </li>
                <li class="info-item">
                    <i class="fa-solid fa-download info-icon"></i>
                    <span>จำนวนดาวน์โหลด: <?= number_format($bookData['downloads']) ?> ครั้ง</span>
                </li>
            </ul>
            <div class="view-and-download">
                <a href="<?= BASE_URL; ?>/view-pdf/<?= urlencode($bookData['pdfFile']); ?>"
                    target="_blank" class="btn-view">
                    <i class="fa-solid fa-eye"></i> <span id="B">ดูหนังสือ</span>
                </a>
                <a href="<?= BASE_URL; ?>/download/<?= $bookData['pdfFile']; ?>" class="btn-download">
                    <i class="fa-solid fa-file-arrow-down"></i> <span id="B">ดาวน์โหลดเอกสาร</span>
                </a>
            </div>
        </div>
    </div>
</div>