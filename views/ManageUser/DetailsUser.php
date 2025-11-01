<?php
$adminData = $userController->getAllLogsByUserId($id);
?>
<div class="page-wrapper">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php'; ?>
    </nav>

    <!-- User Info Card -->
    <section class="user-profile-card">
        <div class="user-avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="user-info">
            <h2 class="user-name">
                <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
            </h2>
            <span class="user-role <?= $adminData['urole'] == 1 ? 'role-super' : 'role-basic'; ?>">
                <?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?>
            </span>
        </div>
    </section>

    <!-- User Details -->
    <section class="user-details-grid">
        <div class="detail-item"><span class="label"><i class="fas fa-fingerprint"></i> รหัสบัญชี</span><span
                class="value"><?= $adminData['user_id'] ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-user"></i> Username</span><span
                class="value"><?= $adminData['username'] ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-shield-alt"></i> สิทธิ์</span><span
                class="value"><?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-toggle-on"></i> สถานะ</span><span
                class="value"><?= ($adminData['status']) == 1 ? 'บัญชีปกติ' : 'บัญชีถูกระงับ'; ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-calendar-plus"></i> สร้างเมื่อ</span><span
                class="value"><?= FullDate($adminData['create_at']) ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-clock"></i> แก้ไขล่าสุด</span><span
                class="value"><?= FullDate($adminData['last_modified']) ?></span></div>
    </section>

    <!-- Action Buttons -->
    <div class="page-actions">
        <a href="javascript:history.back()" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> ย้อนกลับ</a>
        <a href="/manage-users/edit/<?= $adminData['user_id']; ?>" class="btn btn-primary">
            <i class="fas fa-edit"></i>
            แก้ไขข้อมูล</a>
    </div>
</div>