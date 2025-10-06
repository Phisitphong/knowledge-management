<?php
// Helper: ตรวจสอบ Active Menu
function isActive(string $path, bool $strict = true): bool
{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return $strict ? $uri === $path : strpos($uri, $path) === 0;
}

// Helper: Render Menu Item
function renderNavItem(string $path, string $icon, string $label, bool $isActive): string
{
    $activeClass = $isActive ? 'active' : '';
    // ต่อ BASE_URL อัตโนมัติถ้า path ไม่ใช่ URL เต็ม
    $url = (parse_url($path, PHP_URL_SCHEME) === null) ? BASE_URL . $path : $path;

    $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

    return <<<HTML
    <a class="group_li_01 {$activeClass}" href="{$safeUrl}">
        <i class="fa-solid {$icon}"></i>
        <span class="text">{$safeLabel}</span>
    </a>
    HTML;
}

// ตรวจสอบสิทธิ์ผู้ใช้
$isAdmin = $_SESSION['adminLogin'] ?? null;
?>


<aside class="menu_navigator">
    <ul class="sb_ul">
        <?php if (!$isAdmin): ?>
            <li class="group_li">
                <?= renderNavItem('/', 'fa-house', 'หน้าหลัก', isActive('/')) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">ประเภท</span>
                <?= renderNavItem('/sarabun', 'fa-folder', 'สารบรรณ', isActive('/sarabun')) ?>
                <?= renderNavItem('/education', 'fa-print', 'งานศึกษา', isActive('/education')) ?>
                <?= renderNavItem('/printing', 'fa-book', 'งานพิมพ์', isActive('/printing')) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">แชร์เว็บไซต์</span>
                <?= renderNavItem('/share', 'fa-envelope', 'แชร์เว็บไซต์', isActive('/share')) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">จัดการระบบ</span>
                <?= renderNavItem('/dashboard', 'fa-cogs', 'จัดการระบบ', isActive('/dashboard')) ?>
            </li>

        <?php else: ?>
            <li class="group_li">
                <?= renderNavItem('/dashboard', 'fa-tachometer-alt', 'แดชบอร์ด', isActive('/dashboard')) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">การจัดการข้อมูล</span>
                <?= renderNavItem('/manage-books', 'fa-folder', 'การจัดการข้อมูลหนังสือ', isActive('/manage-books', false) && !isActive('/manage-users', false)) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">บัญชีผู้ดูแล</span>
                <?= renderNavItem('/manage-users', 'fa-user-cog', 'จัดการบัญชีผู้ดูแล', isActive('/manage-users', false)) ?>
            </li>
            <li class="group_li">
                <span class="group_title bold">ประวัติการจัดการข้อมูล (Log)</span>
                <?= renderNavItem('/logs-books', 'fa-book', 'ประวัติการจัดการ', isActive('/logs-books', false)) ?>
                <?= renderNavItem('/logs-users', 'fa-user', 'ประวัติการจัดการบัญชีผู้ใช้', isActive('/logs-users', false)) ?>
                <?= renderNavItem('/logs-auth', 'fa-shield-alt', 'ประวัติการเข้าสู่ระบบ', isActive('/logs-auth', false)) ?>
            </li>
        <?php endif; ?>
    </ul>
</aside>