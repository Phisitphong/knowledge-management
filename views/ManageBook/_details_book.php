<!-- === DETAILS BOOK === -->

<?php

// ดึงข้อมูลหนังสือจากฐานข้อมูล
$book = $bookService->getBookById($id);
if (!$book) {
    echo "<p>ไม่พบข้อมูลหนังสือ</p>";
    return;
}
?>
<div class="details-book">

    <!-- BRAEDCRUMB -->
    <?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
    ?>

    <div class="details-book-content">

        <!-- แสดงผลรูปภาพ -->
        <div class="details-book-image">
            <?php if (!empty($book)): ?>
                <img src="<?= BASE_URL . '/assets/uploads/thumbnail/' . htmlspecialchars($book['img']) ?>" alt="Book Image">
            <?php else: ?>
                <img src="<?= BASE_URL; ?>/assets/images/no-image.png" alt="No Image Available">
            <?php endif; ?>
        </div>

        <!-- แสดงผลรายละเอียด พร้อมปุ่ม -->
        <div class="book-details">
            <h2 class="book-name"><?= htmlspecialchars($book['book_name']) ?></h2>
            <ul class="book-details-list">
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-folder"></i> หมวดหมู่:</div>
                    <span class="bold"><?= htmlspecialchars($book['category']) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-building"></i> แผนก:</div>
                    <span class="bold"><?= htmlspecialchars($book['department']) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-file-alt"></i> จำนวนหน้า:</div>
                    <span class="bold"><?= htmlspecialchars($book['pages']) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-calendar-alt"></i> ปีงบประมาณ:</div>
                    <span class="bold"><?= htmlspecialchars($book['fiscal_year']) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-toggle-on"></i> สถานะ:</div>
                    <?php if ($book['status'] == 'publish'): ?>
                        <span class="badge badge-publish"><i class="fas fa-check-circle"></i> เผยแพร่</span>
                    <?php elseif ($book['status'] == 'unpublish'): ?>
                        <span class="badge badge-unpublish"><i class="fas fa-times-circle"></i> ไม่เผยแพร่</span>
                    <?php endif; ?>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-print"></i> สำนักพิมพ์:</div>
                    <span class="bold"><?= FullDate(htmlspecialchars($book['published'])) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-upload"></i> วันที่อัปโหลด:</div>
                    <span class="bold"><?= FullDate(htmlspecialchars($book['uploaded'])) ?></span>
                </li>
                <li class="book-details-item">
                    <div class="li-info"><i class="fas fa-edit"></i> แก้ไขล่าสุด:</div>
                    <span class="bold"><?= FullDate((htmlspecialchars($book['last_modified']))) ?></span>
                </li>
            </ul>

            <!-- ปุ่มแก้ไขและลบ -->
            <div class="action-buttons">
                <a href="<?= BASE_URL; ?>/manage-books/edit/<?= $book['book_id']; ?>" class="btn btn-edit">
                    <i class="fas fa-pencil-alt"></i> แก้ไขข้อมูล
                </a>
                <form action="<?= BASE_URL; ?>/manage-books/delete" method="POST"
                    onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบหนังสือนี้?');">
                    <input type="hidden" name="book_id" value="<?= $book['book_id']; ?>">
                    <button type="submit" class="btn btn-delete">
                        <i class="fas fa-trash-alt"></i> ลบ
                    </button>
                </form>
            </div>
        </div>

    </div>


</div>