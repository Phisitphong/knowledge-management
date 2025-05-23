<!-- HEADER SECTON -->
<header class="manageHeader">
    <!-- Breadcumb -->
    <div class="breadcumb">
        <a href="<?php echo BASE_URL; ?>/dashboard" class="breadcumb-separator">
            <i class="fas fa-home"></i> หน้าหลัก
        </a>
        <span class="breadcumb-separator">/</span>
        <a href="<?= $_SERVER['REQUEST_URI']; ?>" class="breadcumb-link">
            <p class="bold">แชร์เว็บไซต์</p>
        </a>
    </div>
</header>

<div class="sharePage">
    <div class="sharePage-header">
        <span class="sharePage-title bold">แชร์เว็บไซต์</span>
    </div>
    <div class="sharePage-content">
        <div class="share-icon">
            <i class="fa-solid fa-share iconShare"></i>
            <span class="share-text bold">คัดลอกลิงก์</span>
        </div>
        <div class="link-field">
            <i class="fa-solid fa-link"></i>
            <input type="text" id="share-link" value="<?= BASE_URL; ?>" readonly />
            <button class="copy-button" id="copy-btn">Copy</button>
        </div>
    </div>
</div>

<!-- Copy success message -->
<div class="copy-success" id="copy-message">คัดลอกลิงก์แล้ว!</div>