<!-- สร้างหน้าสำหรับแสดงผล Details User -->
<?php
$controller = new UserController($db);

if (empty($id)) {
    echo 'ไม่มีข้อมูล ID';
    return;
}

$adminData = $controller->getUserById($id);

if (!$adminData) {
    echo 'ไม่พบข้อมูลผู้ดูแลระบบ';
    return;
}
?>
<div class="manageUser-header">
    <!-- Breadcrumbs -->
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

    <div class="breadcumb">
        <a href="javascript:history.back()" class="breadcumb-arrow">
            <i class="fas fa-arrow-left"></i>
        </a>

        <a href="<?= BASE_URL; ?>/dashboard" class="breadcumb-separator">
            <i class="fas fa-home"></i> หน้าหลัก
        </a>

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
    <div class="card-header">
        <div class="avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="user-info">
            <p>
                <span class="bold"><?php echo $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?></span>
                <span class="badge badge-admin">ผู้ดูแลระบบ</span>
            </p>
            <span class="status-badge status-active">ใช้งาน</span>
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
            <div class="detail-value">ผู้ดูแลระบบระดับสูง</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-toggle-on"></i> Status
            </div>
            <div class="detail-value">
                <span style="color: var(--success-color);">
                    <i class="fas fa-circle" style="font-size: 10px;"></i> ใช้งาน
                </span>
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-calendar-plus"></i> Account Created
            </div>
            <div class="detail-value"><?= FullDate($adminData['create_at']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-clock"></i> Last Modified
            </div>
            <div class="detail-value">20 กุมภาพันธ์ 2566</div>
        </div>
    </div>
    <div class="contact-section">
        <div>
            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 12px; color: #1e293b;">Email address</h4>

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

            <div class="contact-item">
                <div class="contact-info">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h4>hello@personalemail.com <span class="status-indicator status-verified">✓</span> <span class="status-indicator status-primary">Primary</span></h4>
                    </div>
                </div>
                <div class="contact-meta">
                    <div class="usage">used 2 months ago</div>
                    <div>added 23 Jul, 2024</div>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-info">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h4>charlie_ro@gmail.com <span class="status-indicator status-unverified">⚠ Unverified</span></h4>
                    </div>
                </div>
                <div class="contact-meta">
                    <div class="usage">used 1 year ago</div>
                    <div>added 23 Jul, 2024</div>
                </div>
            </div>

            <div class="add-button">
                <i class="fas fa-plus"></i>
                Add email
            </div>
        </div>
    </div>
    <div class="activity-section">
        <h3><i class="fas fa-history"></i> ประวัติการใช้งาน</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>วันที่และเวลา</th>
                    <th>กิจกรรม</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>20 ก.พ. 2566, 14:30</td>
                    <td>แก้ไขข้อมูลส่วนตัว</td>
                    <td>192.168.1.105</td>
                </tr>
                <tr>
                    <td>15 ก.พ. 2566, 09:12</td>
                    <td>เข้าสู่ระบบ</td>
                    <td>192.168.1.105</td>
                </tr>
                <tr>
                    <td>10 ก.พ. 2566, 16:45</td>
                    <td>แก้ไขสิทธิ์ผู้ใช้งาน</td>
                    <td>192.168.1.105</td>
                </tr>
            </tbody>
        </table>

    </div>
    <div class="admin-actions">
        <a href="javascript:history.back()" class="btn btn-outline">
            <i class="fas fa-arrow-circle-left"></i> ย้อนกลับ
        </a>
        <a href="/manage-users/edit/<?= $adminData['user_id']; ?>" class="btn btn-primary">
            <i class="fas fa-edit"></i> แก้ไขข้อมูล
        </a>
    </div>
</div>