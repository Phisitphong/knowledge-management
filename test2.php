<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การจัดการคลังความรู้</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #007BFF;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        /* Container with max-width */
        .container {
            max-width: 1200px;
            margin: 80px auto 20px auto;
            /* เพิ่ม margin-top เพื่อไม่ให้ทับกับ header */
            display: flex;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #ffffff;
            border-right: 1px solid #ddd;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            overflow-y: auto;
        }

        .sidebar.hidden {
            transform: translateX(-100%);
        }

        .sidebar input[type="text"] {
            width: 100%;
            padding: 8px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .sidebar button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            background-color: #f0f0f0;
            color: #333;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .sidebar button.active,
        .sidebar button:hover {
            background-color: #007BFF;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }

        .card img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            color: #007BFF;
        }

        /* Animation */
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .container {
                padding: 0 10px;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                position: fixed;
                top: 60px;
                left: 0;
                height: calc(100% - 60px);
                z-index: 999;
                transform: translateX(-100%);
                width: 250px;
                box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            }

            .sidebar.visible {
                transform: translateX(0);
            }

            .main-content {
                padding: 80px 20px 20px 20px;
            }

            .menu-toggle {
                position: fixed;
                top: 15px;
                left: 15px;
                background-color: #007BFF;
                color: white;
                border: none;
                padding: 10px;
                border-radius: 4px;
                cursor: pointer;
                z-index: 1001;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>การจัดการคลังความรู้</h1>
    </header>

    <button class="menu-toggle" onclick="toggleSidebar()">☰ เมนู</button>

    <!-- SIDEBAR -->
    <aside class="menu_navigator">
        <ul class="sb_ul">
            <?php
            if (isset($_SESSION['adminLogin']) == NULL) : ?>
                <li class="group_li">
                    <a class="link" href="<?= BASE_URL; ?>">
                        <i class="icon fa-solid fa-house"></i>
                        <span class="text">หน้าหลัก</span>
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">ประเภท</span>
                    <a class="group_li_01 href=" ?category=สารบรรณ<?php echo !empty($book_name) ? '&book_name=' . urlencode($book_name) : ''; ?>" class="<?php echo $active_sarabun ? 'active' : ''; ?>">
                        <i class="fa-solid fa-folder"></i> สารบรรณ
                    </a>
                    <a class="group_li_01 href=" ?category=งานพิมพ์<?php echo !empty($book_name) ? '&book_name=' . urlencode($book_name) : ''; ?>" class="<?php echo $active_equipment ? 'active' : ''; ?>">
                        <i class="fa-solid fa-print"></i> งานพิมพ์
                    </a>
                    <a class="group_li_01 href=" ?category=งานศึกษา<?php echo !empty($book_name) ? '&book_name=' . urlencode($book_name) : ''; ?>" class="<?php echo $active_tools ? 'active' : ''; ?>">
                        <i class="fa-solid fa-book"></i> งานศึกษา
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">แชร์เว็บไซต์</span>
                    <a class="group_li_01 <?= $is_manage ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/notification">
                        <i class="fa-solid fa-envelope"></i>
                        <span class="text">แชร์เว็บไซต์</span>
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">จัดการระบบ</span>
                    <a class="group_li_01 <?= $is_notification ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/dashboard">
                        <i class="fa-solid fa-envelope"></i>
                        <span class="text">จัดการระบบ</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php
            if (isset($_SESSION['adminLogin'])) : ?>
                <li class="group_li">
                    <a class="group_li_01" class="<?php echo $active_sarabun ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/dashboard">
                        <i class="fa-solid fa-home"></i> แดชบอร์ด
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">การจัดการข้อมูล</span>
                    <a class="group_li_01 <?= $is_manage ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/dashboard/manage">
                        <i class="fa-solid fa-folder"></i> การจัดการข้อมูลหนังสือ
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">บัญชีผู้ดูแล</span>
                    <a class="group_li_01 <?= $is_user ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/dashboard/manageuser">
                        <i class="fa-solid fa-folder"></i> จัดการบัญชีผู้ดูแล
                    </a>
                </li>
                <li class="group_li">
                    <span class="group_title">ประวัติการจัดการข้อมูล (Log)</span>
                    <a class="group_li_01 href=" ?category=สารบรรณ<?php echo !empty($book_name) ? '&book_name=' . urlencode($book_name) : ''; ?>" class="<?php echo $active_sarabun ? 'active' : ''; ?>">
                        <i class="fa-solid fa-folder"></i> ประวัติการจัดการข้อมูล
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </aside>

    <!-- ส่วนแสดงหนังสือ -->
    <main class="content">
        <!-- Search Bar -->
        <div class="search-bar">
            <form action="" method="get">
                <div class="input_search">
                    <input type="text" placeholder="ค้นหาหนังสือ...">
                    <button type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </form>
            <div class="content_area_nav">
                <div class="date" id="date"></div>
                <div class="time" id="time"></div>
            </div>
        </div>

        <!-- ลิงก์ไปที่หน้าเดียวกันพร้อมพารามิเตอร์ show=home -->
        <div class="content_all_book">
            <?php for ($i = 0; $i < 7; $i++): ?>
                <a href="?show=home" class="book-content">
                    <img src="assets/uploads/thumbnail/661fb76032cf0.jpg" alt="Book Thumbnail">
                    <div class="book-title">
                        <span>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Blanditiis doloremque quasi ad quidem nesciunt, eos reprehenderit officia magni dolorem harum voluptatem quaerat veritatis?</span>
                    </div>
                </a>
            <?php endfor; ?>
        </div>
    </main>

    <div class="container">
        <aside class="sidebar" id="sidebar">
            <input type="text" id="searchInput" placeholder="ค้นหา...">
            <button class="active" data-category="all">ทั้งหมด</button>
            <button data-category="printing">กองโรงพิมพ์</button>
            <button data-category="archives">กองสารบรรณ</button>
            <button data-category="education">การศึกษา</button>
        </aside>

        <main class="main-content">
            <div class="grid" id="bookGrid">
                <!-- ตัวอย่างหนังสือ -->
                <div class="card" data-category="printing">
                    <img src="assets/uploads/thumbnail/661fb76032cf0.jpg" alt="Book 1">
                    <div class="card-title">หนังสือ 1</div>
                </div>
                <div class="card" data-category="archives">
                    <img src="assets/uploads/thumbnail/661fb76032cf0.jpg" alt="Book 2">
                    <div class="card-title">หนังสือ 2</div>
                </div>
                <div class="card" data-category="education">
                    <img src="assets/uploads/thumbnail/661fb76032cf0.jpg" alt="Book 3">
                    <div class="card-title">หนังสือ 3</div>
                </div>
                <div class="card" data-category="printing">
                    <img src="assets/uploads/thumbnail/661fb76032cf0.jpg" alt="Book 4">
                    <div class="card-title">หนังสือ 4</div>
                </div>
                <div class="card" data-category="archives">
                    <img src="https://via.placeholder.com/200x150?text=หนังสือ+5" alt="Book 5">
                    <div class="card-title">หนังสือ 5</div>
                </div>
                <div class="card" data-category="education">
                    <img src="https://via.placeholder.com/200x150?text=หนังสือ+6" alt="Book 6">
                    <div class="card-title">หนังสือ 6</div>
                </div>
                <div class="card" data-category="printing">
                    <img src="https://via.placeholder.com/200x150?text=หนังสือ+7" alt="Book 7">
                    <div class="card-title">หนังสือ 7</div>
                </div>
                <div class="card" data-category="archives">
                    <img src="https://via.placeholder.com/200x150?text=หนังสือ+8" alt="Book 8">
                    <div class="card-title">หนังสือ 8</div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Toggle Sidebar for Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('visible');
        }

        // Category Filtering
        const buttons = document.querySelectorAll('.sidebar button');
        const cards = document.querySelectorAll('.card');
        const searchInput = document.getElementById('searchInput');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                buttons.forEach(btn => btn.classList.remove('active'));
                // Add active class to the clicked button
                button.classList.add('active');

                const category = button.getAttribute('data-category');
                filterCards(category, searchInput.value.trim().toLowerCase());

                // Hide sidebar on mobile after selection
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('visible');
                }
            });
        });

        // Search Functionality
        searchInput.addEventListener('input', () => {
            const activeButton = document.querySelector('.sidebar button.active');
            const category = activeButton.getAttribute('data-category');
            filterCards(category, searchInput.value.trim().toLowerCase());
        });

        function filterCards(category, searchTerm) {
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                const cardTitle = card.querySelector('.card-title').textContent.toLowerCase();

                const matchesCategory = category === 'all' || cardCategory === category;
                const matchesSearch = cardTitle.includes(searchTerm);

                if (matchesCategory && matchesSearch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Initial Filter
        document.addEventListener('DOMContentLoaded', () => {
            filterCards('all', '');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleButton = document.querySelector('.menu-toggle');
            if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !toggleButton.contains(event.target)) {
                sidebar.classList.remove('visible');
            }
        });
    </script>
</body>

</html>


// $searchTitle = "";
// $searchValue = "";
// $results = [];
// $results_per_page = 20; // เปลี่ยนค่าตามความต้องการ

// // รับค่าหน้าปัจจุบัน
// $page = intval($_GET['page'] ?? 1);

// // รับค่าการค้นหาถ้ามี
// if (!empty($_GET['search'])) {
//     $searchValue = htmlspecialchars($_GET['search']);
//     $searchTitle = "ค้นหา \"$searchValue\" | ";
//     $searchQuery = "%" . $searchValue . "%";

//     // เก็บผลการค้นหาไว้ใน session
//     $_SESSION['search_results'] = $searchQuery;
//     $_SESSION['search_value'] = $searchValue;
// } else {
//     // ใช้ผลการค้นหาจาก session ถ้ามี
//     $searchQuery = $_SESSION['search_results'] ?? null;
//     $searchValue = $_SESSION['search_value'] ?? null;
// }

// // คำนวณ offset สำหรับคำสั่ง SQL LIMIT
// $offset = ($page - 1) * $results_per_page;

// // ตรวจสอบ URI ปัจจุบันเพื่อกำหนด category
// $request_uri = $_SERVER['REQUEST_URI'];

// // คำสั่ง SQL เพื่อดึงข้อมูล
// $query = "SELECT * FROM crud LEFT JOIN info_sciname ON crud.serial_number = info_sciname.serial_number WHERE 1=1";

// // เพิ่มเงื่อนไข categories
// if (strpos($request_uri, '/material') !== false) {
//     $query .= " AND crud.categories = 'วัสดุ'";
// } elseif (strpos($request_uri, '/equipment') !== false) {
//     $query .= " AND crud.categories = 'อุปกรณ์'";
// } elseif (strpos($request_uri, '/tools') !== false) {
//     $query .= " AND crud.categories = 'เครื่องมือ'";
// }

// // เพิ่มเงื่อนไขการค้นหา
// if ($searchQuery) {
//     $query .= " AND (crud.sci_name LIKE :search OR crud.serial_number LIKE :search)";
// }

// $query .= " ORDER BY RAND() ASC LIMIT :offset, :results_per_page";

// // ดึงข้อมูลจากฐานข้อมูล
// $stmt = $conn->prepare($query);

// // bind parameter การค้นหา
// if ($searchQuery) {
//     $stmt->bindParam(':search', $searchQuery, PDO::PARAM_STR);
// }

// $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
// $stmt->bindParam(':results_per_page', $results_per_page, PDO::PARAM_INT);

// $stmt->execute();
// $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// // นับจำนวนรายการทั้งหมด
// $total_records_query = "SELECT COUNT(*) AS total FROM crud LEFT JOIN info_sciname ON crud.serial_number = info_sciname.serial_number WHERE 1=1";

// // เพิ่มเงื่อนไข categories สำหรับนับจำนวน
// if (strpos($request_uri, '/material') !== false) {
//     $total_records_query .= " AND crud.categories = 'วัสดุ'";
// } elseif (strpos($request_uri, '/equipment') !== false) {
//     $total_records_query .= " AND crud.categories = 'อุปกรณ์'";
// } elseif (strpos($request_uri, '/tools') !== false) {
//     $total_records_query .= " AND crud.categories = 'เครื่องมือ'";
// }

// // เพิ่มเงื่อนไขการค้นหาสำหรับนับจำนวน
// if ($searchQuery) {
//     $total_records_query .= " AND (crud.sci_name LIKE :search_count OR crud.serial_number LIKE :search_count)";
// }

// $stmt_count = $conn->prepare($total_records_query);

// // bind parameter การค้นหาสำหรับนับจำนวน
// if ($searchQuery) {
//     $stmt_count->bindParam(':search_count', $searchQuery, PDO::PARAM_STR);
// }

// $stmt_count->execute();
// $total_records = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];

// // ถ้าไม่มีข้อมูลมากกว่าหรือเท่ากับ จำนวนที่กำหนดต่อหน้า ก็ไม่ต้องแสดง pagination
// $pagination_display = $total_records > $results_per_page;

// // ลบตัวแปร search_results และ search_value ใน session
// unset($_SESSION['search_results'], $_SESSION['search_value']);



// // ดึงข้อมูลผู้ใช้งาน

// // ดึงค่าการค้นหาจาก GET
// $book_name = trim($_GET['book_name'] ?? '');
// $category = trim($_GET['category'] ?? '');

// // กำหนดจำนวนรายการต่อหน้า
// $itemsPerPage = 10; // ปรับจำนวนตามต้องการ

// // ดึงหน้าปัจจุบันจาก GET
// $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
// if ($currentPage < 1) $currentPage = 1;

// // สร้างคำสั่ง SQL
// $query = "SELECT * FROM ebook";
// $whereClauses = [];
// $params = [];

// if (!empty($book_name)) {
//     $whereClauses[] = "book_name LIKE :book_name";
//     $params[':book_name'] = "%$book_name%";
// }

// if (!empty($category)) {
//     $whereClauses[] = "category = :category";
//     $params[':category'] = $category;
// }

// if (count($whereClauses) > 0) {
//     $query .= " WHERE " . implode(" AND ", $whereClauses);
// }

// // สร้างคำสั่ง SQL สำหรับนับจำนวนรายการทั้งหมด
// $countQuery = "SELECT COUNT(*) FROM ebook";
// if (count($whereClauses) > 0) {
//     $countQuery .= " WHERE " . implode(" AND ", $whereClauses);
// }
// $countStmt = $conn->prepare($countQuery);
// foreach ($params as $key => $value) {
//     $countStmt->bindValue($key, $value);
// }
// $countStmt->execute();
// $totalItems = $countStmt->fetchColumn();
// $totalPages = ceil($totalItems / $itemsPerPage);
// if ($totalPages < 1) $totalPages = 1;

// if ($currentPage > $totalPages) $currentPage = $totalPages;

// // คำนวณ OFFSET สำหรับการแบ่งหน้า
// $offset = ($currentPage - 1) * $itemsPerPage;

// // ดึงข้อมูลสำหรับหน้าปัจจุบัน
// $finalQuery = $query . " ORDER BY id DESC LIMIT :limit OFFSET :offset";
// $stmt = $conn->prepare($finalQuery);
// foreach ($params as $key => $value) {
//     $stmt->bindValue($key, $value);
// }
// $stmt->bindValue(':limit', $itemsPerPage, PDO::PARAM_INT);
// $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
// $stmt->execute();
// $maintenance = $stmt->fetchAll(PDO::FETCH_ASSOC);