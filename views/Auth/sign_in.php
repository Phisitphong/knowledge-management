<?php

// สร้าง PDO
$database = new Database();
$db = $database->conn;


// สร้าง Model และ Service
$authModel = new AuthModel($db);
$logModel = new LogModel($db);
$logService = new LogService($logModel);
$authService = new AuthService($authModel, $logService);

// สร้าง Controller
$authController = new AuthController($authService);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $authController->Login($username, $password);
}

// ตรวจสอบว่าเข้าสู่ระบบแล้วหรือยัง

$imgLogo = "assets/icons/logo-navy.png";
$imgLogo2 = "assets/icons/sarabun-navy.png";
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบสำหรับผู้ดูแล</title>
    <link rel="icon" href="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" type="image/png">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/sign_in.css">
</head>

<body>
    <main class="sign_in_form">
        <div class="login-container">
            <div class="logo__section">
                <img class="logo__no1" src="<?= $imgLogo; ?>" alt="Logo Navy">
                <img class="logo__no2" src="<?= $imgLogo2; ?>" alt="Logo Sarabun">
            </div>
            <div class="login__form">
                <h1 class="form-title bold">เข้าสู่ระบบผู้ดูแล</h1>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <?= $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="loginForm">
                    <div class="form-group">
                        <label for="username" class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="กรอกชื่อผู้ใช้" autocomplete="username" autofocus required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">รหัสผ่าน</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="กรอกรหัสผ่าน" autocomplete="current-password" required>
                            <span class="password-toggle" role="button" tabindex="0" aria-label="แสดงรหัสผ่าน"
                                aria-pressed="false">
                                <i class="eye fa fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" name="sign-in" id="signInBtn">
                        <span class="bold">เข้าสู่ระบบ</span>
                    </button>

                    <div class="form-footer">
                        <p>บริหารจัดการโดย แผนกกรรมวิธีข้อมูล กองสารบรรณ</p>
                        <p>กรมสารบรรณทหารเรือ</p>
                    </div>
                </form>
            </div>

            <!-- กลับหน้าหลัก -->
            <div class="back-to-home">
                <a href="<?= BASE_URL; ?>" class="btn-back-home">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>กลับหน้าหลัก</span>
                </a>
                </div>
                
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <p class="footer-text">&copy; 2025 แผนกกรรมวิธีข้อมูล กรมสารบรรณทหารเรือ กองทัพเรือ</p>
            </div>
            <div class="footer-developers">
                <p>ออกแบบ และพัฒนาโดยนักศึกษาฝึกงาน
                    <span>นายปรมะ วิพรรณะ</span> และ
                    <span>นายพิสิฐพงศ์ พุ่มกล่อม</span>
                </p>
            </div>
        </div>
    </footer>

    <?php if (isset($_SESSION['login_success'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btn = document.getElementById('signInBtn');
                if (btn) {
                    btn.innerText = "เข้าสู่ระบบสำเร็จ!";
                    btn.classList.add("btn-success");
                    btn.disabled = true;
                }

                setTimeout(() => {
                    window.location.href = "/dashboard";
                }, 1500);
            });
        </script>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>

    <script>
        document.querySelector('.password-toggle').addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });

        <?php if (isset($_SESSION['error'])): ?>
            setTimeout(() => {
                document.getElementById('username').focus();
            }, 100);
        <?php endif; ?>

        const loginForm = document.getElementById('loginForm');
        const signInBtn = document.getElementById('signInBtn');
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            signInBtn.textContent = "กำลังเข้าสู่ระบบ...";
            signInBtn.disabled = true;
            setTimeout(() => {
                loginForm.submit();
            }, 1200);
        });

        const togglePasswordBtn = document.querySelector('.password-toggle');
        const passwordInput = document.getElementById('password');
        const toggleIcon = togglePasswordBtn.querySelector('i');

        function togglePasswordVisibility() {
            const isPasswordVisible = passwordInput.type === 'text';
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            toggleIcon.classList.toggle('fa-eye-slash', isPasswordVisible);
            toggleIcon.classList.toggle('fa-eye', !isPasswordVisible);
            togglePasswordBtn.setAttribute('aria-pressed', String(!isPasswordVisible));
        }

        togglePasswordBtn.addEventListener('click', togglePasswordVisibility);
    </script>
</body>

</html>