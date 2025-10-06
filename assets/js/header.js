document.addEventListener('DOMContentLoaded', () => {
    // Hamburger Menu Toggle
    const hamburger = document.querySelector('.hamburger');
    const mymenu = document.getElementById('mymenu');

    if (hamburger && mymenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mymenu.classList.toggle('active');
        });
    }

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

    // Logout Modal
    const logoutModal = document.getElementById('logoutModal');
    const logoutBtn = document.querySelector('.logout-btn');
    const cancelLogoutBtn = document.querySelector('.cancel-logout');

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

    // Header Hide on Scroll
    const header = document.getElementById('mainHeader');
    let lastScrollTop = 0;

    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > lastScrollTop && scrollTop > header.offsetHeight) {
            header.classList.add('header-hidden');
        } else {
            header.classList.remove('header-hidden');
        }
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });


    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdownMenu.classList.add('hidden');
            logoutModal.classList.add('hidden');
        }
    });

});
