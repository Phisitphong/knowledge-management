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

    <!-- <body>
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
                    <?php if (isset($_SESSION['error'])): ?>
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
                            <input type="password" class="login-form__input" id="password" placeholder="รหัสผ่าน"
                                name="password">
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
    </body> -->


    <!-- <style>
        body {
            background-color: #ffffff;
            color: #1f2937;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 100%;
            max-width: 360px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 2rem;
            background-color: #fff;
        }

        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .logo img {
            width: 48px;
            height: 48px;
        }

        .login-box h2 {
            text-align: center;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .login-box input {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #f9fafb;
            transition: border-color 0.2s;
        }

        .login-box input:focus {
            border-color: #2563eb;
            outline: none;
            background-color: #fff;
        }

        .login-box button {
            width: 100%;
            padding: 0.75rem;
            background-color: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-box button:hover {
            background-color: #1d4ed8;
        }

        .footer {
            text-align: center;
            padding: 1rem 0;
            font-size: 0.875rem;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
    </style>
    </head>

    <body>

        <div class="container">
            <div class="login-box">
                <div class="logo">
    <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png" alt="Logo">
    <h2>Sign in to Your Account</h2>
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>
    </div>
    </div>

    <div class="footer">
        © 2025 YourCompany. Built with minimal love.
    </div>

    </body> -->


    <!DOCTYPE html>
    <html lang="th">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign in - GitHub Style</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Noto Sans', Helvetica, Arial, sans-serif;
                background-color: #ffffff;
                color: #1f2328;
                line-height: 1.5;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .header {
                padding: 16px 0;
                text-align: center;
                border-bottom: 1px solid #d1d9e0;
            }

            .logo {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                font-size: 32px;
                font-weight: 600;
                color: #1f2328;
                text-decoration: none;
                transition: opacity 0.2s ease;
            }

            .logo:hover {
                opacity: 0.7;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                background: #1f2328;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 700;
                font-size: 18px;
            }

            .main-content {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 48px 16px;
            }

            .login-container {
                width: 100%;
                max-width: 340px;
            }

            .login-form {
                background: #ffffff;
                border: 1px solid #d1d9e0;
                border-radius: 6px;
                padding: 24px;
            }

            .form-title {
                font-size: 24px;
                font-weight: 300;
                color: #1f2328;
                text-align: center;
                margin-bottom: 20px;
                letter-spacing: -0.5px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-label {
                display: block;
                font-size: 14px;
                font-weight: 600;
                color: #1f2328;
                margin-bottom: 8px;
            }

            .form-control {
                width: 100%;
                padding: 8px 12px;
                font-size: 14px;
                line-height: 20px;
                color: #1f2328;
                background-color: #ffffff;
                border: 1px solid #d1d9e0;
                border-radius: 6px;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .form-control:focus {
                outline: none;
                border-color: #0969da;
                box-shadow: inset 0 1px 0 rgba(208, 215, 222, 0.2), 0 0 0 2px rgba(9, 105, 218, 0.3);
            }

            .form-control::placeholder {
                color: #656d76;
            }

            .forgot-password {
                text-align: right;
                margin-bottom: 16px;
            }

            .forgot-password a {
                font-size: 12px;
                color: #0969da;
                text-decoration: none;
            }

            .forgot-password a:hover {
                text-decoration: underline;
            }

            .btn-primary {
                width: 100%;
                padding: 8px 16px;
                font-size: 14px;
                font-weight: 500;
                line-height: 20px;
                color: #ffffff;
                background-color: #1f883d;
                border: 1px solid rgba(31, 35, 40, 0.15);
                border-radius: 6px;
                cursor: pointer;
                transition: background-color 0.2s ease;
            }

            .btn-primary:hover {
                background-color: #1a7f37;
            }

            .btn-primary:active {
                background-color: #18762d;
            }

            .divider {
                position: relative;
                text-align: center;
                margin: 24px 0;
                color: #656d76;
                font-size: 12px;
            }

            .divider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 1px;
                background-color: #d1d9e0;
            }

            .divider span {
                background-color: #ffffff;
                padding: 0 12px;
            }

            .oauth-login {
                margin-bottom: 24px;
            }

            .btn-oauth {
                width: 100%;
                padding: 8px 16px;
                font-size: 14px;
                font-weight: 500;
                line-height: 20px;
                color: #1f2328;
                background-color: #f6f8fa;
                border: 1px solid #d1d9e0;
                border-radius: 6px;
                cursor: pointer;
                transition: background-color 0.2s ease, border-color 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                margin-bottom: 8px;
            }

            .btn-oauth:hover {
                background-color: #f3f4f6;
                border-color: #afb8c1;
            }

            .btn-oauth:last-child {
                margin-bottom: 0;
            }

            .signup-prompt {
                text-align: center;
                padding: 16px;
                border: 1px solid #d1d9e0;
                border-radius: 6px;
                margin-top: 16px;
                font-size: 14px;
                color: #656d76;
            }

            .signup-prompt a {
                color: #0969da;
                text-decoration: none;
            }

            .signup-prompt a:hover {
                text-decoration: underline;
            }

            .footer {
                padding: 40px 16px;
                border-top: 1px solid #d1d9e0;
                background-color: #f6f8fa;
            }

            .footer-content {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 24px;
            }

            .footer-logo {
                display: flex;
                align-items: center;
                gap: 8px;
                color: #656d76;
                font-size: 14px;
                font-weight: 500;
            }

            .footer-logo-icon {
                width: 24px;
                height: 24px;
                background: #656d76;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 12px;
                font-weight: 700;
            }

            .footer-links {
                display: flex;
                gap: 32px;
                flex-wrap: wrap;
            }

            .footer-links a {
                color: #0969da;
                text-decoration: none;
                font-size: 12px;
            }

            .footer-links a:hover {
                text-decoration: underline;
            }

            @media (max-width: 544px) {
                .main-content {
                    padding: 24px 16px;
                }

                .login-form {
                    padding: 20px;
                }

                .footer-content {
                    flex-direction: column;
                    text-align: center;
                    gap: 16px;
                }

                .footer-links {
                    justify-content: center;
                    gap: 16px;
                }
            }

            /* Loading state for buttons */
            .btn-loading {
                position: relative;
                color: transparent;
            }

            .btn-loading::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 16px;
                height: 16px;
                margin: -8px 0 0 -8px;
                border: 2px solid transparent;
                border-top-color: currentColor;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }
        </style>
    </head>

    <body>
        <header class="header">
            <a href="#" class="logo">
                <div class="logo-icon">G</div>
                <span>GitStyle</span>
            </a>
        </header>

        <main class="main-content">
            <div class="login-container">
                <div class="login-form">
                    <h1 class="form-title">Sign in to GitStyle</h1>

                    <form id="loginForm">
                        <div class="form-group">
                            <label for="login" class="form-label">Username or email address</label>
                            <input type="text" id="login" name="login" class="form-control"
                                placeholder="ชื่อผู้ใช้หรืออีเมล" autocomplete="username" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="รหัสผ่าน"
                                autocomplete="current-password" required>
                        </div>

                        <div class="forgot-password">
                            <a href="#">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn-primary" id="signInBtn">
                            Sign in
                        </button>
                    </form>

                    <div class="divider">
                        <span>or</span>
                    </div>

                    <div class="oauth-login">
                        <button type="button" class="btn-oauth">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                            </svg>
                            Continue with Google
                        </button>
                        <button type="button" class="btn-oauth">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                            Continue with Facebook
                        </button>
                    </div>
                </div>

                <div class="signup-prompt">
                    New to GitStyle? <a href="#">Create an account</a>.
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-logo">
                    <div class="footer-logo-icon">G</div>
                    <span>&copy; 2025 GitStyle, Inc.</span>
                </div>
                <nav class="footer-links">
                    <a href="#">Terms</a>
                    <a href="#">Privacy</a>
                    <a href="#">Docs</a>
                    <a href="#">Contact GitHub Support</a>
                    <a href="#">Manage cookies</a>
                    <a href="#">Do not share my personal information</a>
                </nav>
            </div>
        </footer>

        <script>
            // Form handling
            const loginForm = document.getElementById('loginForm');
            const signInBtn = document.getElementById('signInBtn');

            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();

                // Add loading state
                signInBtn.classList.add('btn-loading');
                signInBtn.disabled = true;

                // Simulate API call
                setTimeout(() => {
                    signInBtn.classList.remove('btn-loading');
                    signInBtn.disabled = false;

                    // Show success message (for demo)
                    const originalText = signInBtn.textContent;
                    signInBtn.textContent = 'Signed in!';
                    signInBtn.style.backgroundColor = '#1f883d';

                    setTimeout(() => {
                        signInBtn.textContent = originalText;
                    }, 2000);
                }, 2000);
            });

            // Enhanced form validation
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('blur', function () {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.style.borderColor = '#d1242f';
                    } else {
                        this.style.borderColor = '#d1d9e0';
                    }
                });

                input.addEventListener('input', function () {
                    if (this.style.borderColor === 'rgb(209, 36, 47)') {
                        this.style.borderColor = '#d1d9e0';
                    }
                });
            });

            // OAuth button interactions
            const oauthButtons = document.querySelectorAll('.btn-oauth');
            oauthButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<div style="width: 16px; height: 16px; border: 2px solid #656d76; border-top-color: transparent; border-radius: 50%; animation: spin 1s linear infinite;"></div>';

                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 1500);
                });
            });
        </script>
    </body>

    </html>

    </html>
    <?php
} else {
    header('Location:' . BASE_URL . '/dashboard');
    exit();
}
?>