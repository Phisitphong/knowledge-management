<!-- สร้างหน้าสำหรับแสดงผล Details User -->
<?php
$controller = new UserController($db);
$controllerLog = new LogsController($db);

if (empty($id)) {
    echo 'ไม่มีข้อมูล ID';
    return;
}

$adminData = $controller->getUserById($id);

if (!$adminData) {
    echo 'ไม่พบข้อมูลผู้ใช้';
    return;
}

$adminID = $controllerLog->getUserLogs($id);


?>


<div class="manageUser-header">
    <!-- Breadcrumbs -->
    <div class="breadcumb">
        <a href="javascript:history.back()" class="breadcumb-arrow">
            <i class="fas fa-arrow-left"></i>
        </a>

        <a href="<?= BASE_URL; ?>/dashboard" class="breadcumb-separator">
            <i class="fas fa-home"></i> หน้าหลัก
        </a>

        <?php
        $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // สร้างลิสต์ที่แมป URL กับชื่อที่อยากแสดง
        $breadcrumbs = [
            '/manage-book' => 'รายการผู้ดูแลระบบ',
            '/manage-users' => 'รายการสมาชิก',
            '/manage-users/add' => 'เพิ่มสมาชิก',
            '/manage-users/view' => $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname'],
            '/logs-users' => 'ประวัติการใช้งาน',
        ];

        // สร้างเส้นทาง breadcrumb
        $breadcrumbPaths = [];

        // แยก path ออกมาเป็นส่วน ๆ
        $parts = explode('/', trim($currentUrl, '/'));
        $path = '';
        foreach ($parts as $part) {
            $path .= '/' . $part;
            if (isset($breadcrumbs[$path])) {
                $breadcrumbPaths[$path] = $breadcrumbs[$path];
            }
        }
        ?>

        <?php
        $total = count($breadcrumbPaths);
        $i = 0;
        foreach ($breadcrumbPaths as $url => $title):
            $i++;
            ?>
            <span class="breadcumb-separator">/</span>
            <?php if ($i === $total): ?>
                <!-- ตัวสุดท้ายทำตัวหนา -->
                <span class="breadcumb-link"><?= htmlspecialchars($title); ?></span>
            <?php else: ?>
                <!-- ตัวก่อนหน้าทำเป็นลิงก์ธรรมดา -->
                <a href="<?= BASE_URL . $url; ?>" class="breadcumb-separator">
                    <?= htmlspecialchars($title); ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<div class="details_adminUser">
    <div class="card__header">
        <div class="avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="user-info">
            <p>
                <span class="user__info bold">
                    <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
                </span>
                <span class="badge badge-admin">
                    <?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?>
                </span>
            </p>
            <p class="admin__auth">เข้าสู่ระบบล่าสุด: 3 พฤษภาคม 2568 เวลา 10:45 น.</p>
        </div>
    </div>

    <div class="details-grid">
        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-fingerprint"></i> รหัสประจำบัญชี (User ID)
            </div>
            <div class="detail-value">
                <?= $adminData['user_id'] ?>
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-user"></i> Username
            </div>
            <div class="detail-value"><?= $adminData['username'] ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-shield-alt"></i> สิทธิ์ในระบบ
            </div>
            <div class="detail-value">
                <?= $adminData['urole'] == 1 ? 'ผู้ดูแลระบบขั้นสูง' : 'ผู้ดูแลทั่วไป'; ?>
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-toggle-on"></i> สถานะของบัญชี
            </div>
            <div class="detail__status">
                <i class="fas fa-circle"></i>
                <span><?= ($adminData['status']) == 1 ? 'บัญชีปกติ' : 'บัญชีถูกระงับ'; ?></span>
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-calendar-plus"></i> สร้างบัญชีเมื่อ
            </div>
            <div class="detail-value"><?= FullDate($adminData['create_at']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-clock"></i> แก้ไขข้อมูลล่าสุดเมื่อ
            </div>
            <div class="detail-value"><?= FullDate($adminData['last_modified']) ?></div>
        </div>
    </div>
</div>
<div class="activity__section">
    <div class="activity__section__header">
        <i class="fas fa-history"></i> ประวัติการใช้งาน</h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="bold">การกระทำ</th>
                <th class="bold">วันที่และเวลา</th>
                <th class="bold">กิจกรรม</th>
                <th></th>
            </tr>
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
                                <div class="log-changes">
                                    <p><strong><?= $headerChange; ?></strong></p>
                                    <ul>
                                        <?php foreach ($oldData as $key => $oldValue):
                                            if ($key === 'password' && empty($newData[$key]))
                                                continue;
                                            if (!isset($newData[$key]) || strval($newData[$key]) === strval($oldValue))
                                                continue;

                                            $label = $keyLabels[$key] ?? ucfirst($key);

                                            if ($key === 'password') {
                                                echo "<li>{$label} ถูกเปลี่ยนเป็น \"" . htmlspecialchars($newData[$key]) . "\"</li>";
                                            } elseif ($key === 'urole') {
                                                $oldRole = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                $newRole = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                                                echo "<li>{$label}: \"{$oldRole}\" → \"{$newRole}\"</li>";
                                            } else {
                                                echo "<li>{$label} \"" . htmlspecialchars($oldValue) . "\" เปลี่ยนเป็น \"" . htmlspecialchars($newData[$key]) . "\"</li>";
                                            }
                                        endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">ไม่พบข้อมูล log</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="contact-section">
    <div class="contact-item">
        <div class="contact-info">
            <div class="contact-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="contact-details">
                <h4>hi@company.dev <span class="status-indicator status-verified">✓</span></h4>
            </div>
        </div>
        <div class="contact-meta">
            <div class="usage">used 3 hours ago</div>
            <div>added 23 Jul, 2024</div>
        </div>
    </div>
</div>
<div class="admin__actions">
    <a href="javascript:history.back()" class="btn btn-outline">
        <i class="fas fa-arrow-circle-left"></i> ย้อนกลับ
    </a>
    <a href="/manage-users/edit/<?= $adminData['user_id']; ?>" class="btn btn-primary">
        <i class="fas fa-edit"></i> แก้ไขข้อมูล
    </a>
</div>