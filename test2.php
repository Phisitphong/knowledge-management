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