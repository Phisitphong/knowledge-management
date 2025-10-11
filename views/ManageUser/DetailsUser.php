<?php
if (empty($id)) {
    echo '<p class="notice">ไม่มีข้อมูล ID</p>';
    return;
}

$adminData = $userController->getAllLogsByUserId($id);

if (!$adminData) {
    echo '<p class="notice">ไม่พบข้อมูลผู้ใช้</p>';
    return;
}

// breadcrumb
$currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$breadcrumbs = [
    '/manage-users'      => 'รายการสมาชิก',
    '/manage-users/view' => $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname'],
    '/logs-users'        => 'ประวัติการใช้งาน',
];
$breadcrumbPaths = [];
$parts = explode('/', trim($currentUrl, '/'));
$path = '';
foreach ($parts as $part) {
    $path .= '/' . $part;
    if (isset($breadcrumbs[$path])) {
        $breadcrumbPaths[$path] = $breadcrumbs[$path];
    }
}
?>

<div class="page-wrapper">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php'; ?>
    </nav>

    <!-- User Info Card -->
    <section class="user-profile-card">
        <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
        <div class="user-info">
            <h2 class="user-name"><?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?></h2>
            <span class="user-role <?= $adminData['urole'] == 1 ? 'role-super' : 'role-basic'; ?>">
                <?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?>
            </span>
            <p class="user-desc">บัญชีผู้ดูแลระบบ</p>
        </div>
    </section>

    <!-- User Details -->
    <section class="user-details-grid">
        <div class="detail-item"><span class="label"><i class="fas fa-fingerprint"></i> รหัสบัญชี</span><span class="value"><?= $adminData['user_id'] ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-user"></i> Username</span><span class="value"><?= $adminData['username'] ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-shield-alt"></i> สิทธิ์</span><span class="value"><?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-toggle-on"></i> สถานะ</span><span class="value"><?= ($adminData['status']) == 1 ? 'บัญชีปกติ' : 'บัญชีถูกระงับ'; ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-calendar-plus"></i> สร้างเมื่อ</span><span class="value"><?= FullDate($adminData['create_at']) ?></span></div>
        <div class="detail-item"><span class="label"><i class="fas fa-clock"></i> แก้ไขล่าสุด</span><span class="value"><?= FullDate($adminData['last_modified']) ?></span></div>
    </section>

    <!-- Logs -->
    <section class="user-activity">
        <h3 class="section-title"><i class="fas fa-history"></i> ประวัติการใช้งาน</h3>
        <table class="data-table">
            <thead>
                <tr><th>การกระทำ</th><th>วันที่และเวลา</th><th>รายละเอียดการเปลี่ยนแปลง</th></tr>
            </thead>
            <tbody>
                <?php if (!empty($adminID)): ?>
                    <?php foreach ($adminID as $log):
                        $oldData = json_decode($log['log_details'], true);
                        $newData = json_decode($log['log_newdetails'], true);
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($log['log_action']) ?></td>
                            <td><?= htmlspecialchars($log['log_date']) ?></td>
                            <td>
                                <?php if (strtoupper($log['log_action']) === 'UPDATE' && !empty($oldData) && !empty($newData)): ?>
                                    <ul class="log-list">
                                        <?php foreach ($oldData as $key => $oldValue):
                                            if ($key === 'password' && empty($newData[$key])) continue;
                                            if (!isset($newData[$key]) || strval($newData[$key]) === strval($oldValue)) continue;
                                            $label = $keyLabels[$key] ?? ucfirst($key);
                                            if ($key === 'urole') {
                                                $oldRole = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                $newRole = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                echo "<li>{$label}: \"{$oldRole}\" → \"{$newRole}\"</li>";
                                            } else {
                                                echo "<li>{$label}: \"" . htmlspecialchars($oldValue) . "\" → \"" . htmlspecialchars($newData[$key]) . "\"</li>";
                                            }
                                        endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="no-data">ไม่พบข้อมูล log</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <!-- Action Buttons -->
    <div class="page-actions">
        <a href="javascript:history.back()" class="btn btn-outline"><i class="fas fa-arrow-left"></i> ย้อนกลับ</a>
        <a href="/manage-users/edit/<?= $adminData['user_id']; ?>" class="btn btn-primary"><i class="fas fa-edit"></i> แก้ไขข้อมูล</a>
    </div>
</div>
