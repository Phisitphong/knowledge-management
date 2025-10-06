<?php

// ตรวจสอบว่ามีการส่งข้อมูล POST มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['user_id'] ?? null; // ตรวจสอบว่ามี user_id หรือไม่

    $data = [
        'username' => $_POST['username'],
        'title' => $_POST['title'],
        'firstname' => $_POST['firstname'],
        'lastname' => $_POST['lastname'],
        'urole' => $_POST['urole'],
        'status' => $_POST['status'],
        'action_by' => $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']
    ];

    // password กรอกใหม่เท่านั้นถึงจะบันทึก
    if (!empty($_POST['password'])) {
        $data['password'] = $_POST['password'];
    }

    // ตรวจสอบว่ามีการส่ง user_id มาหรือไม่
    if (isset($_POST['user_id'])) {
        // กรณีแก้ไขข้อมูล
        $dataID = $_POST['user_id'];
        $userController->updateUser($dataID, $data);
    } else {
        // กรณีเพิ่มข้อมูลใหม่
        $userController->createUser($data);
    }
}

if (isset($id)) {
    $user_id = $id;
    $userData = $userController->getUserById($user_id);
}
?>

<!-- Alert -->
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/core/Flash.php'; ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/views/ManageBook/Alert.php'; ?>

<div class="manageUser-addEdit">
    <div class="manageUser-header">
        <?php
        include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
        ?>
    </div>

    <!-- แบบฟอร์มผู้ใช้พร้อม -->
    <form id="userForm" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="form-user">
        <?php if (isset($userData['user_id'])): ?>
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($userData['user_id']); ?>">
        <?php endif; ?>

        <!-- SECTION 1 -->
        <section class="form-section">
            <div class="section-header">
                <span class="section-title">ข้อมูลเข้าสู่ระบบ</span>
                <span class="section-desc">กรุณากรอกข้อมูลสำหรับการเข้าสู่ระบบของผู้ดูแล พร้อมข้อมูลส่วนตัว</span>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้ (USERNAME)</label>
                    <input type="text" id="username" name="username" value="<?= $userData['username'] ?? ''; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">รหัสผ่าน (PASSWORD)</label>
                    <input type="password" id="password" name="password">
                </div>

                <!-- ================================
     Custom Dropdown แบบ Slack-Style
     ================================ -->
                <div class="form-group">
                    <label for="title">คำนำหน้า</label>

                    <div class="custom-select" id="customTitleSelect">
                        <!-- Trigger แสดงค่าที่เลือก -->
                        <div class="select-trigger">
                            <?= !empty($userData['title']) ? htmlspecialchars($userData['title']) : 'กรุณาเลือก' ?>
                        </div>

                        <!-- รายการตัวเลือก -->
                        <div class="options">
                            <div class="optgroup">จ่า</div>
                            <div class="option" data-value="จ.ต.">จ่าตรี</div>
                            <div class="option" data-value="จ.ท.">จ่าโท</div>
                            <div class="option" data-value="จ.อ.">จ่าเอก</div>

                            <div class="optgroup">พันจ่า</div>
                            <div class="option" data-value="พ.จ.ต.">พันจ่าตรี</div>
                            <div class="option" data-value="พ.จ.ท.">พันจ่าโท</div>
                            <div class="option" data-value="พ.จ.อ.">พันจ่าเอก</div>

                            <div class="optgroup">เรือ</div>
                            <div class="option" data-value="ร.ต.">เรือตรี</div>
                            <div class="option" data-value="ร.ท.">เรือโท</div>
                            <div class="option" data-value="ร.อ.">เรือเอก</div>

                            <div class="optgroup">นาวา</div>
                            <div class="option" data-value="น.ต.">นาวาตรี</div>
                            <div class="option" data-value="น.ท.">นาวาโท</div>
                            <div class="option" data-value="น.อ.">นาวาเอก</div>
                        </div>

                        <!-- hidden input เก็บค่าไปส่ง PHP -->
                        <input type="hidden" name="title" id="title"
                            value="<?= htmlspecialchars($userData['title'] ?? '') ?>">
                    </div>
                </div>

                <!-- ================================
     CSS (Custom Select Style)
     ================================ -->
                <style>
                    .form-group {
                        display: flex;
                        flex-direction: column;
                        gap: 6px;
                        font-family: "Sarabun", sans-serif;
                        width: 280px;
                    }

                    .form-group label {
                        font-size: 14px;
                        font-weight: 500;
                        color: #333;
                    }

                    .custom-select {
                        position: relative;
                        user-select: none;
                    }

                    .select-trigger {
                        padding: 10px 14px;
                        border: 1px solid #ddd;
                        border-radius: 10px;
                        background: #fff;
                        cursor: pointer;
                        font-size: 14px;
                        color: #333;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        transition: border 0.2s ease, box-shadow 0.2s ease;
                    }

                    .select-trigger::after {
                        content: "▾";
                        /* ลูกศร */
                        font-size: 14px;
                        color: #666;
                    }

                    .select-trigger.active {
                        border-color: #007aff;
                        box-shadow: 0 0 0 3px rgba(0, 122, 255, 0.2);
                    }

                    .options {
                        position: absolute;
                        top: calc(100% + 4px);
                        left: 0;
                        right: 0;
                        background: #fff;
                        border: 1px solid #ddd;
                        border-radius: 10px;
                        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
                        max-height: 220px;
                        overflow-y: auto;
                        display: none;
                        z-index: 100;
                        animation: fadeIn 0.15s ease-in-out;
                    }

                    .option,
                    .optgroup {
                        padding: 10px 14px;
                        font-size: 14px;
                    }

                    .option {
                        cursor: pointer;
                        transition: background 0.2s;
                    }

                    .option:hover {
                        background: #f5f5f5;
                    }

                    .option.selected {
                        background: #eaf3ff;
                        font-weight: 600;
                        color: #007aff;
                    }

                    .optgroup {
                        font-weight: bold;
                        font-size: 13px;
                        color: #666;
                        background: #fafafa;
                        cursor: default;
                    }

                    @keyframes fadeIn {
                        from {
                            opacity: 0;
                            transform: translateY(-5px);
                        }

                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                </style>

                <!-- ================================
     JavaScript (Custom Select Logic)
     ================================ -->
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const select = document.getElementById("customTitleSelect");
                        const trigger = select.querySelector(".select-trigger");
                        const options = select.querySelector(".options");
                        const hiddenInput = select.querySelector("input[name='title']");

                        // เปิด/ปิด dropdown
                        trigger.addEventListener("click", () => {
                            options.style.display = options.style.display === "block" ? "none" : "block";
                            trigger.classList.toggle("active");
                        });

                        // เลือก option
                        select.querySelectorAll(".option").forEach(opt => {
                            opt.addEventListener("click", () => {
                                const value = opt.dataset.value;
                                const text = opt.textContent;

                                // อัพเดท trigger text
                                trigger.textContent = text;
                                // อัพเดท hidden input
                                hiddenInput.value = value;

                                // mark option ที่เลือก
                                select.querySelectorAll(".option").forEach(o => o.classList.remove("selected"));
                                opt.classList.add("selected");

                                // ปิด dropdown
                                options.style.display = "none";
                                trigger.classList.remove("active");
                            });
                        });

                        // ปิด dropdown เมื่อคลิกรอบนอก
                        document.addEventListener("click", e => {
                            if (!select.contains(e.target)) {
                                options.style.display = "none";
                                trigger.classList.remove("active");
                            }
                        });

                        // ✅ ตั้งค่าเริ่มต้นจาก PHP ($userData['title'])
                        const preselected = hiddenInput.value;
                        if (preselected) {
                            const preOpt = select.querySelector(`.option[data-value="${preselected}"]`);
                            if (preOpt) {
                                trigger.textContent = preOpt.textContent;
                                preOpt.classList.add("selected");
                            }
                        }
                    });
                </script>

                <div class="form-group">
                    <label for="firstname">ชื่อ</label>
                    <input type="text" id="firstname" name="firstname" value="<?= $userData['firstname'] ?? ''; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="lastname">นามสกุล</label>
                    <input type="text" id="lastname" name="lastname" value="<?= $userData['lastname'] ?? ''; ?>"
                        required>
                </div>
            </div>
        </section>

        <!-- SECTION 2 -->
        <section class="form-section">
            <div class="section-header">
                <span class="section-title">ประเภทการเข้าถึง</span>
                <span class="section-desc">กำหนดระดับสิทธิ์ในการเข้าถึงข้อมูลของผู้ดูแลระบบ</span>
            </div>
            <div class="radio-group">
                <label>
                    <input type="radio" name="urole" value="1" <?= ($userData['urole'] ?? '') === '1' ? 'checked' : '' ?>>
                    <span class="radio-title">ผู้ดูแลระบบเต็มรูปแบบ</span>
                    <small>จัดการทุกอย่างในระบบได้</small>
                </label>
                <label>
                    <input type="radio" name="urole" value="2" <?= ($userData['urole'] ?? '') === '2' ? 'checked' : '' ?>>
                    <span class="radio-title">ผู้ดูแลเฉพาะหมวดหนังสือ</span>
                    <small>จัดการเฉพาะข้อมูลหนังสือ</small>
                </label>
            </div>
        </section>

        <!-- SECTION 3 -->
        <section class="form-section">
            <div class="section-header">
                <span class="section-title">สถานะการใช้งาน</span>
                <span class="section-desc">กำหนดสถานะบัญชีผู้ดูแลระบบ</span>
            </div>
            <div class="radio-group">
                <label>
                    <input type="radio" name="status" value="1" <?= ($userData['status'] ?? '') === '1' ? 'checked' : '' ?>>
                    <span class="radio-title">พร้อมใช้งาน</span>
                    <small>เข้าสู่ระบบและจัดการได้</small>
                </label>
                <label>
                    <input type="radio" name="status" value="2" <?= ($userData['status'] ?? '') === '2' ? 'checked' : '' ?>>
                    <span class="radio-title">ระงับบัญชี</span>
                    <small>ไม่สามารถเข้าสู่ระบบ</small>
                </label>
            </div>
        </section>

        <!-- ACTION -->
        <div class="form-actions">
            <button type="button" class="btn btn-secondary">ยกเลิก</button>
            <button id="saveButton" type="submit" class="btn btn-primary" disabled>
                <?= isset($userData) ? 'บันทึกการแก้ไข' : 'บันทึก'; ?>
            </button>
        </div>
    </form>
</div>


<!-- ===============
    JAVASCRIPT
    ================ -->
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("userForm");
        const saveButton = document.getElementById("saveButton");

        // เก็บค่าเริ่มต้นของฟอร์ม
        const originalData = new FormData(form);
        let isFormChanged = false;

        // ฟังก์ชันเปรียบเทียบค่าใหม่กับค่าเริ่มต้น
        function checkFormChanged() {
            isFormChanged = false; // reset
            const currentData = new FormData(form);
            for (let [key, value] of currentData.entries()) {
                if (originalData.get(key) !== value) {
                    isFormChanged = true;
                    break;
                }
            }
            // อัปเดตปุ่มบันทึก
            saveButton.disabled = !isFormChanged;
        }


        // ตรวจสอบการเปลี่ยนแปลงใน input, textarea, select
        form.querySelectorAll("input, select, textarea").forEach((el) => {
            el.addEventListener("input", checkFormChanged);
            el.addEventListener("change", checkFormChanged); // สำหรับ radio, select
        });

        // เริ่มต้นด้วยการ disable ปุ่ม
        saveButton.disabled = true;
    });
</script>