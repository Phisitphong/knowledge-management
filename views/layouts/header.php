<header class="header" id="mainHeader">
    <nav class="header_nav">
        <a class="logo" href="https://www.admin.navy.mi.th/new_2023/main/index.php">
            <img src="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" alt="Logo">
            <div class="header_navbanner_name_00">
                <p class="header_navbanner_name-1 bold">คลังความรู้ กรมสารบรรณทหารเรือ</p>
                <p class="header_navbanner_name-2">กองทัพเรือ</p>
            </div>
        </a>
        <button class="hamburger" aria-label="เปิดเมนู">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <?php if (isset($_SESSION['adminLogin'])) : ?>
            <!-- User Dropdown -->
            <div class="user_dropdown">
                <div class="userInfo" onclick="toggleDropdown()">
                    <i class="fa-solid fa-user"></i>
                    <span>
                        <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
                    </span>
                    <i class="fa-solid fa-chevron-down dropdown-icon"></i>
                </div>
                <div class="dropdownMenu" id="dropdownMenu">
                    <a href="#" class="dropdownItem">
                        <i class="fa-solid fa-user"></i>
                        ข้อมูลส่วนตัว
                    </a>
                    <a class="dropdownItem logout sign-out">
                        <i class="fa-solid fa-sign-out"></i>
                        ลงชื่อออกจากระบบ
                    </a>
                </div>
            </div>

            <!-- JavaScript สำหรับ Dropdown -->
            <script>
                function toggleDropdown() {
                    var dropdown = document.getElementById("dropdownMenu");
                    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
                }

                // ซ่อน Dropdown เมื่อคลิกข้างนอก
                document.addEventListener("click", function(event) {
                    var dropdown = document.getElementById("dropdownMenu");
                    var userInfo = document.querySelector(".userInfo");

                    if (!userInfo.contains(event.target)) {
                        dropdown.style.display = "none";
                    }
                });
            </script>
        <?php endif; ?>
    </nav>
</header>

<!-- โมดัลออกจากระบบ -->
<div class="logoutMODAL" id="logoutModal">
    <div class="logoutMODAL_content">
        <div class="logoutMODAL_popup">
            <div class="logoutMODAL_sec01">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>คุณต้องการลงชื่อออกจากระบบหรือไม่?</span>
            </div>
            <div class="logoutMODAL_sec02">
                <a href="<?php echo BASE_URL; ?>/logout" class="profileUser">ยืนยัน</a>
                <button class="cancel_del">ยกเลิก</button>
            </div>
        </div>
    </div>
</div>

<!-- สคริปต์สำหรับการเปิด/ปิดเมนูและโมดัล รวมถึงปุ่มกลับขึ้นบน -->
<script>
    // เปิด/ปิดเมนูแบบแฮมเบอร์เกอร์
    const hamburger = document.querySelector('.hamburger');
    const mymenu = document.getElementById('mymenu');

    hamburger.addEventListener('click', () => {
        mymenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    // เปิดโมดัลออกจากระบบ
    const signOutBtn = document.querySelector('.sign-out');
    const logoutModal = document.getElementById('logoutModal');
    const cancelBtn = document.querySelector('.cancel_del');

    if (signOutBtn) {
        signOutBtn.addEventListener('click', () => {
            logoutModal.style.display = 'flex';
        });
    }

    // ปิดโมดัล
    cancelBtn.addEventListener('click', () => {
        logoutModal.style.display = 'none';
    });

    // ปิดโมดัลเมื่อคลิกนอกเนื้อหา
    window.addEventListener('click', (e) => {
        if (e.target == logoutModal) {
            logoutModal.style.display = 'none';
        }
    });

    // การเพิ่มแอนิเมชันสำหรับการเลื่อนหน้าจอ
    let lastScrollTop = 0;
    const header = document.getElementById('mainHeader');
    const headerHeight = header.offsetHeight;
    let didScroll = false;

    window.addEventListener('scroll', () => {
        didScroll = true;
        updateBackToTop();
    });

    setInterval(() => {
        if (didScroll) {
            hasScrolled();
            didScroll = false;
        }
    }, 250);

    function hasScrolled() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop && scrollTop > headerHeight) {
            // เลื่อนลง - ซ่อน header
            header.classList.add('header-hidden');
        } else {
            // เลื่อนขึ้น - แสดง header
            header.classList.remove('header-hidden');
        }

        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // สำหรับ Mobile หรือ scrollTop < 0
    }
</script>