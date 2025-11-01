<div class="home-header">
    <div>
        <h1 class="home-title">คลังความรู้</h1>
        <p class="home-subtitle">กรมสารบรรณทหารเรือ</p>
    </div>
    <form method="GET" class="filter-form">
        <div class="filter-input">
            <?php $search = isset($_GET['searchForm']) ? $_GET['searchForm'] : ''; ?>
            <label for="searchInput" class="bold">ค้นหา</label>
            <div class="filterSearch">
                <div class="filter-search"><input type="search" name="searchForm"
                        value="<?= htmlspecialchars($search); ?>" placeholder="ค้นหา">
                </div>
                <button type="submit">
                    <i class="fa-solid fa-search"></i>
                </button>
            </div>
        </div>
    </form>
</div>


<?php if (!empty($books)): ?>
    <div class="book-list">
        <?php foreach ($books as $value): ?>
            <div class="book-row">
                <div class="book-thumb">
                    <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= htmlspecialchars($value['img']); ?>"
                        alt="Book Thumbnail">
                </div>

                <div class="book-info">
                    <h3 class="book-name"><?= htmlspecialchars($value['book_name']); ?></h3>
                    <p class="book-category">หมวดหมู่ <?= htmlspecialchars($value['category']); ?></p>
                    <p class="book-department">แผนก <?= htmlspecialchars($value['department']); ?></p>
                </div>

                <div class="book-meta">
                    <span class="book-count">จำนวน <span class="bold"><?= htmlspecialchars($value['pages']); ?></span> หน้า
                    </span>
                </div>

                <div class="book-actions">
                    <a href="<?= BASE_URL; ?>/book/<?= $value['book_id']; ?>" class="btn btn-detail">
                        <i class="fas fa-eye"></i> รายละเอียด
                    </a>
                    <a href="<?= BASE_URL; ?>/view-pdf/<?= $value['pdfFile']; ?>/<?= $value['book_id']; ?>" class="btn btn-view">
                        <i class="fas fa-file-alt"></i> ดูไฟล์
                    </a>
                    <a href="<?= BASE_URL; ?>/download/<?= $value['pdfFile']; ?>/<?= $value['book_id']; ?>" class="btn btn-download">
                        <i class="fas fa-download"></i> ดาวน์โหลด
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="book__notfound">
        <i class="fas fa-exclamation-circle"></i>
        <p class="not__found__text bold">ไม่พบข้อมูลหนังสือภายในระบบ</p>
    </div>
<?php endif; ?>
<?php if (isset($totalPages) && $totalPages > 1): ?>
    <div class="pagination">
        <?php
        $queryString = http_build_query([]);
        $querySuffix = $queryString ? '?' . $queryString : '';
        ?>
        <?php if ($currentPage > 1): ?>
            <a class="pagination-btn" href="/1<?= $querySuffix ?>">&laquo;</a>
            <a class="pagination-btn" href="/<?= $currentPage - 1 ?><?= $querySuffix ?>">&lsaquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $isActive = ((int) $i === (int) $currentPage) ? 'active' : ''; ?>
            <a href="/<?= $i ?><?= $querySuffix ?>" class="<?= $isActive ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a class="pagination-btn" href="/<?= $currentPage + 1 ?><?= $querySuffix ?>">&rsaquo;</a>
            <a class="pagination-btn" href="/<?= $totalPages ?><?= $querySuffix ?>">&raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>