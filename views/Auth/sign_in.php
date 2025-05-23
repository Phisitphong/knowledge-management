<?php

require_once '././controllers/AuthController.php';

$database = new Database();
$db = $database->conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $controller = new AuthController($db);
    $controller->signIn($username, $password);
}


if (!isset($_SESSION['adminLogin'])) {

    $imgLogo = "assets/icons/logo-navy.png";
    $imgLogo2 = "assets/icons/sarabun-navy.png";

?>
    <!DOCTYPE html>
    <html lang="th">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>เข้าสู่ระบบสำหรับผู้ดูแล</title>
        <link rel="icon" href="<?= BASE_URL; ?>/<?= $imgLogo2; ?>" type="image/x-icon">
        <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/sign_in.css">
        <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/styles/footer.css">
    </head>

    <body>
        <div class="form__sign_in">
            <div class="form__content">
                <div class="login-form__logo">
                    <img src="<?php echo $imgLogo; ?>" alt="Logo" class="login-form__logo-image1">
                    <img src="<?php echo $imgLogo2; ?>" alt="Logo" class="login-form__logo-image2">
                </div>
                <form method="POST" class="form__login" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form__login__header">
                        <p class="bold">เข้าสู่ระบบ</p>
                    </div>
                    <?php if (isset($_SESSION['error'])) : ?>
                        <div class="login-form__error">
                            <?php
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php endif; ?>
                    <div class="input_form">
                        <input type="text" class="login-form__input" placeholder="ชื่อผู้ใช้" name="username" autofocus>
                        <div class="login-form__password-container">
                            <input type="password" class="login-form__input" id="password" placeholder="รหัสผ่าน" name="password">
                            <i class="fas fa-eye-slash" onclick="togglePassword()"></i>
                        </div>
                    </div>
                    <div class="login-form__actions">
                        <button type="submit" class="login-form__button" name="sign-in">เข้าสู่ระบบ</button>
                    </div>
                    <div class="login-form__footer">
                        <p>
                            บริหารจัดการโดย แผนกกรรมวิธีข้อมูล กองสารบรรณ <br> กรมสารบรรณทหารเรือ
                        </p>
                    </div>
                </form>
            </div>
        </div>
        <footer class="footer">
            <div class="footer__content">
                <p class="footer__text">แผนกกรรมวิธีข้อมูล กรมสารบรรณทหารเรือ</p>
                <p class="footer__text">
                    ออกแบบ และพัฒนาโดยนักศึกษาฝึกงาน:
                    <span>นายปรมะ วิพรรณะ, นายพิสิฐพงศ์ พุ่มกล่อม</span>
                </p>
            </div>
        </footer>
        <script>
            // ฟังก์ชัน togglePassword ใช้สำหรับเปิด/ปิดการแสดงข้อมูลในช่องรหัสผ่าน
            function togglePassword() {
                const passwordField = document.getElementById("password");
                const toggleIcon = document.querySelector(".login-form__password-toggle");

                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    toggleIcon.classList.remove("fa-eye-slash");
                    toggleIcon.classList.add("fa-eye");
                } else {
                    passwordField.type = "password";
                    toggleIcon.classList.remove("fa-eye");
                    toggleIcon.classList.add("fa-eye-slash");
                }
            }
        </script>
    </body>

    </html>
<?php
} else {
    header('Location:' . BASE_URL . '/dashboard');
    exit();
}
?>