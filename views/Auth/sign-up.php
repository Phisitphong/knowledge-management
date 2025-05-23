<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    
    <link href="../assets/logo/sarabun-navy.png" rel="shortcut icon" type="image/x-icon" />
    <link rel="stylesheet" href="../assets/css/sign-up-page.css">
</head>

<body>
    <main class="modal">
        <div class="modal-content">
            <form action="../auth/sign-up-db.php" method="POST">
                <header class="form-header">
                    <div class="logo">
                        <img src="../assets/logo/sarabun-navy.png" alt="Logo" class="logo-navy">
                    </div>
                    <h2>สมัครสมาชิกผู้ดูแลระบบคลังความรู้</h2>
                </header>

                <!-- แจ้งเตือน -->
                <?php if (isset($_SESSION['success'])) { ?>
                    <div class="alert alert-success">
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php } ?>

                <!-- ฟอร์มข้อมูลผู้ใช้ -->
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้</label>
                    <input type="text" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
                </div>

                <div class="form-group">
                    <label for="password">รหัสผ่าน</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
                        <span class="toggle-password" onclick="togglePasswordVisibility('password')">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                    <div class="password-field">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="ยืนยันรหัสผ่านอีกครั้ง" required>
                        <span class="toggle-password" onclick="togglePasswordVisibility('confirm_password')">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="title">คำนำหน้า</label>
                    <select id="title" name="title" required>
                        <option value="" disabled selected>กรุณาเลือก</option>
                        <optgroup label="จ่า">
                            <option value="จ.ต.">จ่าตรี</option>
                            <option value="จ.ท.">จ่าโท</option>
                            <option value="จ.อ.">จ่าเอก</option>
                        </optgroup>
                        <optgroup label="พันจ่า">
                            <option value="พ.จ.ต.">พันจ่าตรี</option>
                            <option value="พ.จ.ท.">พันจ่าโท</option>
                            <option value="พ.จ.อ.">พันจ่าเอก</option>
                        </optgroup>
                        <optgroup label="เรือ">
                            <option value="ร.ต.">เรือตรี</option>
                            <option value="ร.ท.">เรือโท</option>
                            <option value="ร.อ.">เรือเอก</option>
                        </optgroup>
                        <optgroup label="นาวา">
                            <option value="น.ต.">นาวาตรี</option>
                            <option value="น.ท.">นาวาโท</option>
                            <option value="น.อ.">นาวาเอก</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="surname">ชื่อ</label>
                        <input type="text" id="surname" name="surname" placeholder="กรอกชื่อ" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">นามสกุล</label>
                        <input type="text" id="lastname" name="lastname" placeholder="กรอกนามสกุล" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmWORD">ใส่คำยืนยันตัวตน</label>
                    <input type="text" id="confirmWORD" name="confirmWORD" placeholder="กรอกคำยืนยันตัวตน" required>
                </div>

                <!-- ปุ่มสมัครสมาชิก -->
                <div class="form-actions">
                    <button type="submit" name="sign-up" class="btn btn-primary">สมัครสมาชิก</button>
                </div>

                <!-- ลิงก์เข้าสู่ระบบ -->
                <div class="form-footer">
                    <p>มีบัญชีแล้ว? <a href="sign-in.php">เข้าสู่ระบบ <i class="fa-solid fa-arrow-right"></i></a></p>
                </div>

                <!-- ข้อมูลลิขสิทธิ์ -->
                <footer class="form-copyright">
                    บริหารจัดการโดย แผนกกรรมวิธีข้อมูล กองสารบรรณ กรมสารบรรณทหารเรือ
                </footer>
            </form>
        </div>
    </main>

    <!-- สคริปต์แสดง/ซ่อน รหัสผ่าน -->
    <script>
        function togglePasswordVisibility(inputId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = passwordInput.nextElementSibling.querySelector('i');
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>

</html>