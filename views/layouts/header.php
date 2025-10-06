<header class="header" id="mainHeader">
    <nav class="header_nav">
        <div class="logo">
            <a href="https://www.admin.navy.mi.th/new_2023/main/index.php">
                <img src="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" alt="Logo">
            </a>
            <div class="header_navbanner_name_00">
                <a href="<?= BASE_URL ?>" class="header_navbanner_name-1 bold">คลังความรู้ กรมสารบรรณทหารเรือ</a>
                <p class="header_navbanner_name-2">กองทัพเรือ</p>
            </div>
        </div>
        <button class="hamburger" aria-label="เปิดเมนู">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <?php if (isset($_SESSION['adminLogin'])): ?>
            <!-- User Dropdown -->
            <div class="user_dropdown">
                <div class="userInfo" onclick="toggleDropdown()">
                    <i class="fa-solid fa-user"></i>
                    <span>
                        <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
                    </span>
                    <i class="fa-solid fa-chevron-down dropdown-icon"></i>
                </div>
                <div class="dropdownMenu hidden" id="dropdownMenu">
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
        <?php endif; ?>
    </nav>
</header>

<!-- โมดัลออกจากระบบ -->
<div class="logoutMODAL hidden" id="logoutModal">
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
<!-- JavaScript สำหรับ Dropdown -->
<script>
    // User Dropdown
    const userInfo = document.querySelector('.userInfo');
    const dropdownMenu = document.getElementById('dropdownMenu');

    if (userInfo && dropdownMenu) {
        userInfo.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!userInfo.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
    }

    // เปิด/ปิดเมนูแบบแฮมเบอร์เกอร์
    const hamburger = document.querySelector('.hamburger');
    const mymenu = document.getElementById('mymenu');

    hamburger.addEventListener('click', () => {
        mymenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    // เปิดโมดัลออกจากระบบ

    // if (signOutBtn) {
    //     signOutBtn.addEventListener('click', () => {
    //         logoutModal.style.display = 'flex';
    //     });
    // }

    // // ปิดโมดัล
    // cancelBtn.addEventListener('click', () => {
    //     logoutModal.style.display = 'none';
    // });

    // // ปิดโมดัลเมื่อคลิกนอกเนื้อหา
    // window.addEventListener('click', (e) => {
    //     if (e.target == logoutModal) {
    //         logoutModal.style.display = 'none';
    //     }
    // });

    // Logout Modal
    const logoutModal = document.getElementById('logoutModal');
    const logoutBtn = document.querySelector('.sign-out');
    const cancelLogoutBtn = document.querySelector('.cancel_del');

    if (logoutBtn && logoutModal && cancelLogoutBtn) {
        logoutBtn.addEventListener('click', () => {
            logoutModal.classList.remove('hidden');
        });

        cancelLogoutBtn.addEventListener('click', () => {
            logoutModal.classList.add('hidden');
        });

        window.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                logoutModal.classList.add('hidden');
            }
        });
    }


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


    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdownMenu.classList.add('hidden');
            logoutModal.classList.add('hidden');
        }
    });
</script>