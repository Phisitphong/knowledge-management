<?php

$controller = new UserController($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'])) {
        // กรณีแก้ไขข้อมูล
        $id = $_POST['id'];
        $controller->deleteUser($id);
    } else {
        echo 'ไม่มีข้อมูล';
    }
}
?>

<div class="manageUser-addEdit">
    <!-- HEADER SECTON -->
    <div class="manageUser-header">
        <?php $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // สร้างลิสต์ที่แมป URL กับชื่อที่อยากแสดง
        $breadcrumbs = [
            '/manage-book' => 'จัดการหนังสือภายในระบบ',
            '/manage-book/add' => 'เพิ่มหนังสือภายในระบบ',
            '/manage-users' => 'รายการสมาชิก',
            '/manage-users/add' => 'เพิ่มสมาชิก',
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

            <?php foreach ($breadcrumbPaths as $url => $title): ?>
                <span class="breadcumb-separator">/</span>
                <a href="<?= BASE_URL . $url; ?>" class="breadcumb-link">
                    <p class="bold"><?= htmlspecialchars($title); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <a href="<?php echo BASE_URL; ?>/manage-users/add" class="button_add">
            <p class="bold">เพิ่มบัญชีผู้ดูแล</p>
        </a>
    </div>

    <!-- ตารางรายชื่อ -->

    <table class="user-table">
        <thead>
            <tr>
                <th class="bold ">ข้อมูลผู้ดูแลระบบ</th>
                <th class="bold ">ประเภท</th>
                <th class="bold ">สถานะ</th>
                <th class="bold ">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($user)) : ?>
                <?php foreach ($user as $key => $value) : ?>
                    <tr>
                        <td>
                            <div class="member-info">
                                <div class="member-details">
                                    <span class="member-name bold"><?= htmlspecialchars($value['title'] . $value['firstname'] . ' ' . $value['lastname']); ?></span> <span> (<?= $value['user_id']; ?>)</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="status <?= $value['urole'] === '1' ? 'status-admin' : 'status-user' ?>">
                                <i class="<?= $value['urole'] === '1' ? 'fas fa-user-shield' : 'fas fa-book' ?>"></i>
                                <?= $value['urole'] === '1' ? 'บัญชีเต็มรูปแบบ' : 'บัญชีเข้าถึงแค่การจัดการหนังสือ' ?>
                            </span>
                        </td>
                        <td>
                            <span class="status <?= $value['status'] === '1' ? 'status-online' : 'status-suspended' ?>">
                                <i class="<?= $value['status'] === '1' ? 'fas fa-circle-check' : 'fas fa-ban' ?>"></i>
                                <?= $value['status'] === '1' ? 'ออนไลน์' : 'ระงับบัญชี'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions-buttons">
                                <!-- ปุ่มดูรายละเอียด -->
                                <a href="/manage-users/view/<?= $value['user_id']; ?>" class="btn__view">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- ปุ่มแก้ไข -->
                                <a href="/manage-users/edit/<?= $value['user_id']; ?>" class="btn__edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- ปุ่มลบ -->
                                <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                    <div class="tooltip">
                                        <!-- <span class="tooltip-text">Delete this book</span> -->
                                        <span class="btn__delete" data-modal="<?= $value['id']; ?>" onclick="showDialog(this)">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                        <div class="confirmation-dialog" id="modal-<?= $value['id']; ?>">
                                            <h3>ยืนยันการลบบัญชี ?</h3>
                                            <p>This action cannot be undone.</p>
                                            <div class="dialog-buttons">
                                                <input type="hidden" name="id" value="<?= $value['id']; ?>">
                                                <span class="cancel-button" onclick="closeDialog(<?= $value['id']; ?>)">Cancel</span>
                                                <button class="delete-button" type="submit">Delete</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="text-center">ไม่มีข้อมูลสมาชิก</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <style>
        .user-table tbody tr {
            border-bottom: 1px solid var(--gray-medium);
            transition: all 0.3s ease;
        }

        .user-table tbody td {
            padding: 1em 1.2em;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-medium);
        }

        /* ปรับแต่งสถานะ */
        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .status-admin {
            background-color: var(--success-light);
            color: var(--success-color);
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .status-user {
            background-color: var(--warning-light);
            color: var(--warning-color);
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .status-online {
            background-color: var(--success-light);
            color: var(--success-color);
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .status-suspended {
            background-color: var(--danger-light);
            color: var(--danger-color);
            border: 1px solid rgba(244, 67, 54, 0.2);
        }

        .status i {
            margin-right: 8px;
            font-size: 1rem;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-table tbody tr {
            animation: fadeIn 0.3s ease-out forwards;
            animation-delay: calc(var(--index, 0) * 0.2s);
            opacity: 0;
        }

        /* เพิ่ม JavaScript เพื่อกำหนด index สำหรับ animation */
    </style>

    <script>
        // กำหนด animation delay สำหรับแต่ละแถว
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.user-table tbody tr');
            rows.forEach((row, index) => {
                row.style.setProperty('--index', index);
            });
        });
    </script>
</div>

<!-- รูปโปรไฟล์ -->
<!-- <div class="form-section">
    <h2 class="section-title">รูปโปรไฟล์</h2>
    <div class="upload-area">
        <i class="fas fa-cloud-upload-alt upload-icon"></i>
        <p class="upload-text">ลากไฟล์มาวางที่นี่ หรือ คลิกเพื่อเลือกไฟล์</p>
        <p class="upload-note">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
        <input type="file" id="profile-upload" hidden accept="image/*">
    </div>
</div>
<script>
    // File upload handling
    const uploadArea = document.querySelector('.upload-area');
    const fileInput = document.getElementById('profile-upload');

    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#3498db';
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.style.borderColor = '#e2e8f0';
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#e2e8f0';

        const files = e.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            // Add preview handling here if needed
        }
    });

    fileInput.addEventListener('change', () => {
        // Add preview handling here if needed
    });
</script> -->