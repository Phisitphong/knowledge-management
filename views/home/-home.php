<!-- ============== BRAEDCUMB =============== -->
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
?>
<!-- ============== END BRAEDCUMB =============== -->

<?php if (!empty($books)): ?>
    <div class="book__container">
        <?php foreach ($books as $value): ?>
            <a href="<?= BASE_URL; ?>/book/<?= $value['book_id']; ?>" class="book-content">
                <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= htmlspecialchars($value['img']); ?>"
                    alt="Book Thumbnail">
                <div class="book-title">
                    <div class="bold">
                        <?= htmlspecialchars($value['book_name']); ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="book__notfound">
        <i class="fas fa-exclamation-circle"></i>
        <p class="not__found__text bold">ไม่พบข้อมูลหนังสือภายในระบบ</p>
    </div>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // เลือกทุกคอนเทนเนอร์หนังสือ
        const bookContents = document.querySelectorAll('.book-content');

        bookContents.forEach(book => {
            const titleElement = book.querySelector('.book-title .bold');
            const titleContainer = book.querySelector('.book-title');

            // ทำเฉพาะเมื่อมี element
            if (!titleElement || !titleContainer) return;

            // เพิ่ม event listener สำหรับ hover
            book.addEventListener('mouseenter', function () {
                // ตรวจสอบว่าข้อความยาวเกินกว่ากล่องหรือไม่
                if (titleElement.scrollWidth > titleContainer.clientWidth) {
                    // คำนวณระยะทางที่ต้องเลื่อน
                    const scrollDistance = -(titleElement.scrollWidth - titleContainer.clientWidth + 30);

                    // คำนวณระยะเวลา (ข้อความยาว = เวลานานขึ้น)
                    const duration = Math.max(8, Math.abs(scrollDistance) / 50); // ปรับตามความเหมาะสม

                    // ตั้งค่า CSS Variable สำหรับระยะเลื่อน
                    titleElement.style.setProperty('--scroll-distance', `${scrollDistance}px`);

                    // ตั้งค่า animation duration
                    titleElement.style.animationDuration = `${duration}s`;

                    // เริ่ม animation
                    titleElement.classList.add('scrolling-text');
                }
            });

            // รีเซ็ตเมื่อเอาเมาส์ออก
            book.addEventListener('mouseleave', function () {
                titleElement.classList.remove('scrolling-text');
            });
        });
    });
</script>