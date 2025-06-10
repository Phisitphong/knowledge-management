<?php

// require section
require_once './assets/config/config.php';
require_once './assets/config/database.php';
require_once './assets/includes/convertToThaiDateTime.php';
require_once './controllers/AuthController.php';
require_once './controllers/UserController.php';

$database = new Database();
$db = $database->conn;


$userData = null; // ตัวแปรเก็บข้อมูลผู้ใช้ในกรณีแก้ไข

$controller = new UserController($db);


// ตรวจสอบว่ามีการส่งข้อมูล POST มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'user_id' => $_POST['user_id'],
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'title' => $_POST['title'],
        'firstname' => $_POST['firstname'],
        'lastname' => $_POST['lastname'],
        'urole' => $_POST['urole'],
        'status' => "1"
    ];

    $action_by = $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname'];

    // ตรวจสอบว่ามีการส่ง user_id มาหรือไม่
    if (isset($_POST['user_id'])) {
        // กรณีแก้ไขข้อมูล
        $dataID = $_POST['user_id'];
        $controller->updateUser($dataID, $data, $action_by);
    } else {
        // กรณีเพิ่มข้อมูลใหม่
        $controller->createUser($data);
    }
}

if (isset($id)) {
    $user_id = $id;
    $userData = $controller->getUserById($user_id);
}
?>

<!-- Alert -->
<?php require_once './core/Flash.php'; ?>

<!-- Alert -->
<?php if (Flash::has('success')): ?>
    <div class="popup-alert success">
        <i class="fa-regular fa-circle-check"></i>
        <span>เพิ่มข้อมูลสำเร็จ</span>
        <!-- <span><?= Flash::get('success') ?></span> -->
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>
<?php if (Flash::has('error')): ?>
    <div class="popup-alert error">
        <i class="fa-regular fa-circle-xmark"></i>
        <span><?= Flash::get('error') ?></span>
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>


<div class="manageUser-addEdit">
    <div class="manageUser-header">
        <!-- Breadcrumbs -->
        <?php
        $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // สร้างลิสต์ที่แมป URL กับชื่อที่อยากแสดง
        $breadcrumbs = [
            '/manage-book' => 'รายการผู้ดูแลระบบ',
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

    <!-- แบบฟอร์มผู้ใช้พร้อม Header และ CSS ใหม่ -->
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="form__user">
        <?php if (isset($userData['user_id'])): ?>
            <input type="text" name="user_id" value="<?= htmlspecialchars($userData['user_id']); ?>">
        <?php endif; ?>
        <!-- ส่วนข้อมูลเข้าสู่ระบบ -->
        <div class="form-header">
            <h4 class="bold">ข้อมูลเข้าสู่ระบบ</h4>
            <p>กรุณากรอกข้อมูลสำหรับการเข้าสู่ระบบของผู้ดูแล กรอกข้อมูลส่วนตัวของผู้ดูแลระบบ</p>
        </div>
        <div class="form-section">
            <div class="form__col">
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้ (USERNAME)</label>
                    <input type="text" id="username" name="username" value="<?= $userData['username'] ?? ''; ?>">
                    <input type="hidden" name="urole" value="0">
                </div>
                <div class="form-group">
                    <label for="password">รหัสผ่าน (PASSWORD)</label>
                    <input type="text" id="password" name="password">

                </div>
            </div>

            <!-- ส่วนข้อมูลส่วนตัว -->
            <div class="form__col">
                <div class="form-group">
                    <label for="title">คำนำหน้า</label>
                    <select id="title" name="title">
                        <option value="" disabled <?= empty($userData['title']) ? 'selected' : '' ?>>กรุณาเลือก</option>

                        <optgroup label="จ่า">
                            <option value="จ.ต." <?= ($userData['title'] ?? '') === 'จ.ต.' ? 'selected' : '' ?>>จ่าตรี
                            </option>
                            <option value="จ.ท." <?= ($userData['title'] ?? '') === 'จ.ท.' ? 'selected' : '' ?>>จ่าโท
                            </option>
                            <option value="จ.อ." <?= ($userData['title'] ?? '') === 'จ.อ.' ? 'selected' : '' ?>>จ่าเอก
                            </option>
                        </optgroup>

                        <optgroup label="พันจ่า">
                            <option value="พ.จ.ต." <?= ($userData['title'] ?? '') === 'พ.จ.ต.' ? 'selected' : '' ?>>
                                พันจ่าตรี</option>
                            <option value="พ.จ.ท." <?= ($userData['title'] ?? '') === 'พ.จ.ท.' ? 'selected' : '' ?>>
                                พันจ่าโท</option>
                            <option value="พ.จ.อ." <?= ($userData['title'] ?? '') === 'พ.จ.อ.' ? 'selected' : '' ?>>
                                พันจ่าเอก</option>
                        </optgroup>

                        <optgroup label="เรือ">
                            <option value="ร.ต." <?= ($userData['title'] ?? '') === 'ร.ต.' ? 'selected' : '' ?>>เรือตรี
                            </option>
                            <option value="ร.ท." <?= ($userData['title'] ?? '') === 'ร.ท.' ? 'selected' : '' ?>>เรือโท
                            </option>
                            <option value="ร.อ." <?= ($userData['title'] ?? '') === 'ร.อ.' ? 'selected' : '' ?>>เรือเอก
                            </option>
                        </optgroup>

                        <optgroup label="นาวา">
                            <option value="น.ต." <?= ($userData['title'] ?? '') === 'น.ต.' ? 'selected' : '' ?>>นาวาตรี
                            </option>
                            <option value="น.ท." <?= ($userData['title'] ?? '') === 'น.ท.' ? 'selected' : '' ?>>นาวาโท
                            </option>
                            <option value="น.อ." <?= ($userData['title'] ?? '') === 'น.อ.' ? 'selected' : '' ?>>นาวาเอก
                            </option>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label for="firstname">ชื่อ</label>
                    <input type="text" id="firstname" name="firstname" value="<?= $userData['firstname'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label for="lastname">นามสกุล</label>
                    <input type="text" id="lastname" name="lastname" value="<?= $userData['lastname'] ?? ''; ?>">
                </div>
            </div>
        </div>


        <!-- ส่วนประเภทการเข้าถึง -->
        <div class="form__subheader">
            <h4 class="bold">ประเภทการเข้าถึง</h4>
            <p>กำหนดระดับสิทธิ์ในการเข้าถึงข้อมูลของผู้ดูแลระบบ</p>
        </div>
        <div class="radio-group">
            <label class="radio-option">
                <input type="radio" name="urole" value="1" <?= ($userData['urole'] ?? '') === '1' ? 'checked' : '' ?>>
                <div class="radio_descrition">
                    <span class="radio-title bold">ผู้ดูแลระบบเต็มรูปแบบ</span>
                    <small>สามารถจัดการข้อมูลทั้งหมดภายในระบบได้ เช่น หนังสือ, ผู้ใช้, และประวัติการใช้งาน</small>
                </div>
            </label>
            <label class="radio-option">
                <input type="radio" name="urole" value="2" <?= ($userData['urole'] ?? '') === '2' ? 'checked' : '' ?>>
                <div class="radio_descrition">
                    <span class="radio-title bold">ผู้ดูแลเฉพาะหมวดหนังสือ</span>
                    <small>สามารถจัดการเฉพาะข้อมูลหนังสือเท่านั้น ไม่สามารถเข้าถึงข้อมูลผู้ใช้หรือ log ได้</small>
                </div>
            </label>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-secondary">ยกเลิก</button>
            <button type="submit"
                class="btn btn-primary"><?= isset($userData) ? 'บันทึกการแก้ไข' : 'บันทึก'; ?></button>
        </div>
    </form>
</div>

<style>
    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translate(-50%, -60%);
        }

        100% {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    @keyframes fadeOut {
        0% {
            opacity: 1;
            transform: translate(-50%, -50%);
        }

        100% {
            opacity: 0;
            transform: translate(-50%, -40%);
        }
    }

    .popup-alert {
        position: fixed;
        top: 20%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: white;
        color: #333;
        border-radius: 8px;
        padding: 16px 24px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 300px;

        /* Animation default state */
        animation: fadeIn 0.5s ease forwards;
    }

    /* Add fade out class */
    .popup-alert.fade-out {
        animation: fadeOut 0.5s ease forwards;
    }

    .popup-alert.success i {
        color: #4caf50;
    }

    .popup-alert.success span {
        font-size: 0.9rem;
    }

    .popup-alert.error {
        border-left: 6px solid #f44336;
    }

    .popup-alert .close__popupalert {
        border: none;
        font-size: 1em;
        cursor: pointer;
        color: #fff;
        background-color: #4caf50;
        border-radius: 4px;
        padding: 0.25rem 0.6rem;
        transition: background 0.2s;
    }

    .popup-alert .close__popupalert:hover {
        background-color: #388e3c;
    }
</style>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const alerts = document.querySelectorAll('.popup-alert');

        alerts.forEach(alert => {
            // ปิดเองหลัง 5 วินาที พร้อม fade out
            setTimeout(() => {
                alert.classList.add('fade-out');

                // remove alert element after animation ends
                alert.addEventListener('animationend', () => {
                    alert.remove();
                });
            }, 5000);

            // ปิดแบบ manual (กดปุ่ม)
            const closeBtn = alert.querySelector('.close__popupalert');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    alert.classList.add('fade-out');
                    alert.addEventListener('animationend', () => {
                        alert.remove();
                    });
                });
            }
        });
    });
</script>