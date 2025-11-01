<div class="dashboard">
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">ระบบจัดการหนังสือ</h1>
            <p class="dashboard-subtitle">ข้อมูลสถิติและการจัดการคลังหนังสือ</p>
        </div>
        <div class="action-buttons">
            <a href="<?= BASE_URL; ?>/manage-books/add" class="button_add">
                <p class="bold">เพิ่มหนังสือ</p>
            </a>
        </div>
    </div>
    <div class="dashboard">
        <div class="stats">
            <div class="stat-card stat-books">
                <div class="stats_header">
                    <i class="fas fa-book"></i>
                    <span>หนังสือทั้งหมด</span>
                </div>
                <div class="stats_content">
                    <p class="bold"><?= number_format($stats['total_books']); ?></p>
                    <span>รายการ</span>
                </div>
                <div class="more-info">
                    <div class="more-info-content">
                        <a href="<?= BASE_URL; ?>/manage-books" class="more-info-link">ดูรายละเอียดเพิ่มเติม</a>
                    </div>
                </div>
            </div>
            <div class="stat-card stat-views">
                <div class="stats_header">
                    <i class="fas fa-eye"></i>
                    <span>ยอดการเข้าชม</span>
                </div>
                <div class="stats_content">
                    <p class="bold"><?= number_format($stats['total_views']); ?></p>
                    <span>ครั้ง</span>
                </div>
            </div>
            <div class="stat-card stat-downloads">
                <div class="stats_header">
                    <i class="fas fa-download"></i>
                    <span>ยอดการดาวน์โหลด</span>
                </div>
                <div class="stats_content">
                    <p class="bold"><?= number_format($stats['total_downloads']); ?></p>
                    <span>ครั้ง</span>
                </div>
            </div>
            <div class="stat-card stat-admins">
                <div class="stats_header">
                    <i class="fas fa-user-shield"></i>
                    <span>บัญชีผู้ดูแลระบบ</span>
                </div>
                <div class="stats_content">
                    <p class="bold"><?= number_format($stats['total_admins']); ?></p>
                    <span>บัญชี</span>
                </div>
                <div class="more-info">
                    <div class="more-info-content">
                        <a href="<?= BASE_URL; ?>/manage-users" class="more-info-link">ดูรายละเอียดเพิ่มเติม</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>