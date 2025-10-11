<!-- <header class="header" id="mainHeader">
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
            <div class="user_dropdown">
                <div class="userInfo" onclick="toggleDropdown()">
                    <i class="fa-solid fa-user"></i>
                    <span>
                        <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
                    </span>
                    <i class="fa-solid fa-chevron-down dropdown-icon"></i>

                    <a href="<?php echo BASE_URL; ?>/logout" class="profileUser">ออกจากระบบ</a>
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
</header> -->

<header class="header" id="mainHeader">
    <nav class="header_nav">
        <!-- ====== LOGO ====== -->
        <div class="logo">
            <a href="https://www.admin.navy.mi.th/new_2023/main/index.php">
                <img src="<?= BASE_URL; ?>/assets/icons/sarabun-navy.png" alt="Logo">
            </a>
            <div class="header_text">
                <a href="<?= BASE_URL ?>" class="header_title">คลังความรู้ กรมสารบรรณทหารเรือ</a>
                <p class="header_subtitle">กองทัพเรือ</p>
            </div>
        </div>

        <!-- ====== Hamburger (Mobile) ====== -->
        <button class="hamburger" aria-label="เปิดเมนู" onclick="toggleMenu()">
            <span class="bar"></span><span class="bar"></span><span class="bar"></span>
        </button>

        <!-- ====== User Info + Logout Button ====== -->
        <?php if (isset($_SESSION['adminLogin'])): ?>
            <div class="user_wrapper">
                <div class="user_info">
                    <i class="fa-solid fa-user user_icon"></i>
                    <span class="user_name">
                        <?= $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']; ?>
                    </span>
                    <a href="<?= BASE_URL; ?>/logout" class="logout_btn">
                        <i class="fa-solid fa-sign-out"></i> ออกจากระบบ
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </nav>
</header>


<style>
    /* ====== HEADER BASE ====== */
    .header {
        width: 100%;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header_nav {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0.6rem 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* ====== LOGO ====== */
    .logo {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .logo img {
        height: 46px;
        width: auto;
    }

    .header_text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .header_title {
        font-size: 1.05rem;
        color: #1a1a1a;
        font-weight: 600;
        text-decoration: none;
    }

    .header_subtitle {
        font-size: 0.85rem;
        color: #555;
    }

    /* ====== USER SECTION ====== */
    .user_wrapper {
        display: flex;
        align-items: center;
        position: relative;
    }

    .user_info {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
        position: relative;
        background: #f9fafb;
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        transition: background 0.3s ease;
    }

    .user_info:hover {
        background: #eef1f5;
    }

    .user_icon {
        background: #e5ebf5;
        color: #1a3d7c;
        border-radius: 50%;
        padding: 6px;
        font-size: 0.9rem;
    }

    .user_name {
        font-weight: 500;
        font-size: 0.95rem;
        color: #333;
        position: relative;
    }

    /* ====== LOGOUT BUTTON (ข้างชื่อ) ====== */
    .logout_btn {
        opacity: 0;
        pointer-events: none;
        margin-left: 0.8rem;
        background: #f8d7da;
        color: #b71c1c;
        border: 1px solid #f5c2c7;
        padding: 0.35rem 0.7rem;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .logout_btn i {
        font-size: 0.8rem;
    }

    /* แสดงปุ่มตอน hover */
    .user_info:hover .logout_btn {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0);
    }

    /* Hover ปุ่ม */
    .logout_btn:hover {
        background: #b71c1c;
        color: #fff;
        border-color: #b71c1c;
    }

    /* ====== HAMBURGER ====== */
    .hamburger {
        display: none;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
        background: none;
        border: none;
        cursor: pointer;
    }

    .bar {
        width: 22px;
        height: 2px;
        background: #333;
        border-radius: 4px;
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 768px) {
        .header_nav {
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .header_text {
            display: none;
            /* ซ่อนชื่อยาวบนมือถือ */
        }

        .hamburger {
            display: flex;
        }

        .user_info {
            font-size: 0.9rem;
            padding: 0.4rem 0.6rem;
        }

        .logout_btn {
            position: absolute;
            top: 100%;
            right: 0;
            margin-left: 0;
            margin-top: 0.4rem;
        }
    }
</style>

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