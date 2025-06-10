<!-- == SIDEBAR ==  -->
<?php
// ตรวจสอบ URL ของหน้าเว็บปัจจุบัน
$request_uri = $_SERVER['REQUEST_URI'];

// กำหนดค่าเริ่มต้นให้ตัวแปรที่ใช้ในเงื่อนไข
$active_home = ($request_uri === '/');
$active_sarabun = ($request_uri === '/sarabun');
$active_education = ($request_uri === '/education');
$active_printing = ($request_uri === '/printing');
$active_share = ($request_uri === '/share');

// ตรวจสอบค่าของ $request_uri และพารามิเตอร์ GET
$active_dashboard = ($request_uri === '/dashboard');

// ตรวจสอบว่าคือ /dashboard/manageusers และเส้นทางย่อยของมัน
$active_manageUser = strpos($request_uri, '/manage-users') === 0;

// ตรวจสอบว่าคือ /dashboard/manage และเส้นทางย่อยของมัน (แต่ไม่ใช่ manageusers)
$active_manage = strpos($request_uri, '/manage-books') === 0 && !$active_manageUser;

// ตรวจสอบว่าคือ /dashboard/logs และเส้นทางย่อยของมัน
$active_logBooks = strpos($request_uri, '/logs-books') === 0;
$active_logUsers = strpos($request_uri, '/logs-users') === 0;

?>

<aside class="menu_navigator">
    <ul class="sb_ul">
        <?php if (isset($_SESSION['adminLogin']) == NULL) : ?>
            <li class="group_li">
                <a class="group_li_01 <?= $active_home ? 'active' : ''; ?>" href="<?= BASE_URL; ?>">
                    <i class="icon fa-solid fa-house"></i>
                    <span class="text">หน้าหลัก</span>
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">ประเภท</span>
                <a class="group_li_01 <?php echo $active_sarabun ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/sarabun">
                    <i class="fa-solid fa-folder"></i> สารบรรณ
                </a>
                <a class="group_li_01 <?php echo $active_education ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/education">
                    <i class="fa-solid fa-print"></i> งานศึกษา
                </a>
                <a class="group_li_01 <?php echo $active_printing ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/printing">
                    <i class="fa-solid fa-book"></i> งานพิมพ์
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">แชร์เว็บไซต์</span>
                <a class="group_li_01 <?= $active_share ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/share">
                    <i class="fa-solid fa-envelope"></i>
                    <span class="text">แชร์เว็บไซต์</span>
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">จัดการระบบ</span>
                <a class="group_li_01" href="<?= BASE_URL; ?>/dashboard">
                    <i class="fa-solid fa-cogs"></i>
                    <span class="text">จัดการระบบ</span>
                </a>
            </li>

            <!-- SESSION ADMIN -->
        <?php elseif (isset($_SESSION['adminLogin'])) : ?>
            <li class="group_li">
                <a class="group_li_01 <?= $active_dashboard ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/dashboard">
                    <i class="fa-solid fa-tachometer-alt"></i>
                    แดชบอร์ด
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">การจัดการข้อมูล</span>
                <a class="group_li_01 <?= $active_manage ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/manage-books">
                    <i class="fa-solid fa-folder"></i>
                    การจัดการข้อมูลหนังสือ
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">บัญชีผู้ดูแล</span>
                <a class="group_li_01 <?= $active_manageUser ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/manage-users">
                    <i class="fa-solid fa-user-cog"></i>
                    จัดการบัญชีผู้ดูแล
                </a>
            </li>
            <li class="group_li">
                <span class="group_title">ประวัติการจัดการข้อมูล (Log)</span>
                <a class="group_li_01 <?= $active_logBooks ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/logs-books">
                    <i class="fa-solid fa-book"></i>
                    ประวัติการจัดการ
                </a>
                <a class="group_li_01 <?= $active_logUsers ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/logs-users">
                    <i class="fa-solid fa-user"></i>
                    ประวัติการจัดการบัญชีผู้ใช้
                </a>
                <a class="group_li_01 <?= $active_logAuth ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/logs-auth">
                    <i class="fa-solid fa-shield-alt"></i>
                    ประวัติการเข้าสู่ระบบ
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>