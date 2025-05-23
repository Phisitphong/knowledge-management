<?php

$fetchBook = new BookController($db);
$book = $fetchBook->getAllBooks();

?>
<div class="wrapper">
    <!-- Content Section -->
    <section class="crud-section">
        <div class="dashboard">
            <!-- DASHBOARD_HEADER -->
            <div class="dashboard__header">
                <div class="header__left">
                    <p>
                        <i class="fas fa-book-open me-2"></i>
                        <span class="bold">ระบบการจัดการคลังความรู้</span>
                    </p>
                </div>
                <div class="datetime" id="datetime">
                    <div id="date"></div>
                    <div id="time"></div>
                </div>
            </div>
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">ระบบจัดการหนังสือ</h1>
                    <p class="dashboard-subtitle">ข้อมูลสถิติและการจัดการคลังหนังสือ</p>
                </div>
                <div class="action-buttons">
                    <button><i class="fas fa-book"></i> เพิ่มหนังสือ</button>
                    <button><i class="fas fa-file-export"></i> ส่งออกรายงาน</button>
                </div>
            </div>
            <!-- STATS -->
            <div class="dashboard">
                <div class="stats">
                    <div class="stat-card stat-books">
                        <div class="stats_header">
                            <span>หนังสือทั้งหมด</span>
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stats_content">
                            <p class="bold">100</p>
                            <span>รายการ</span>
                        </div>
                        <div class="trend up">
                            <i class="fas fa-arrow-up"></i> เพิ่มขึ้น 16% จากเดือนที่แล้ว
                        </div>
                    </div>

                    <div class="stat-card stat-views">
                        <div class="stats_header">
                            <span>ยอดการเข้าชม</span>
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="stats_content">
                            <p class="bold">156,842</p>
                            <span>ครั้ง</span>
                        </div>
                        <div class="trend up">
                            <i class="fas fa-arrow-up"></i> เพิ่มขึ้น 23% จากเดือนที่แล้ว
                        </div>
                    </div>

                    <div class="stat-card stat-downloads">
                        <div class="stats_header">
                            <span>ยอดการดาวน์โหลด</span>
                            <i class="fas fa-download"></i>
                        </div>
                        <div class="stats_content">
                            <p class="bold">89,521</p>
                            <span>ครั้ง</span>
                        </div>
                        <div class="trend up">
                            <i class="fas fa-arrow-up"></i> เพิ่มขึ้น 12% จากเดือนที่แล้ว
                        </div>
                    </div>

                    <div class="stat-card stat-admins">
                        <div class="stats_header">
                            <span>บัญชีผู้ดูแลระบบ</span>
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stats_content">
                            <p class="bold">42</p>
                            <span>บัญชี</span>
                        </div>
                        <div class="trend up">
                            <i class="fas fa-arrow-up"></i> เพิ่มขึ้น 5% จากเดือนที่แล้ว
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard">
                <div class="chart-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title">สถิติการเข้าชมและดาวน์โหลดรายเดือน</div>
                            <div class="chart-options">
                                <div class="chart-option">รายวัน</div>
                                <div class="chart-option active">รายเดือน</div>
                                <div class="chart-option">รายปี</div>
                            </div>
                        </div>

                        <div class="chart-content">
                            <div class="chart-y-axis">
                                <div class="axis-label">50K</div>
                                <div class="axis-label">40K</div>
                                <div class="axis-label">30K</div>
                                <div class="axis-label">20K</div>
                                <div class="axis-label">10K</div>
                                <div class="axis-label">0</div>
                            </div>

                            <div class="bar-chart">
                                <div class="bar-container">
                                    <div class="bar" style="height: 30%; background-color: #3b82f6;">
                                        <div class="bar-label">8.2K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 45%; background-color: #3b82f6;">
                                        <div class="bar-label">12.5K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 60%; background-color: #3b82f6;">
                                        <div class="bar-label">16.8K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 55%; background-color: #3b82f6;">
                                        <div class="bar-label">15.3K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 75%; background-color: #3b82f6;">
                                        <div class="bar-label">21.4K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 90%; background-color: #3b82f6;">
                                        <div class="bar-label">24.6K</div>
                                    </div>
                                </div>
                                <div class="bar-container">
                                    <div class="bar" style="height: 100%; background-color: #3b82f6;">
                                        <div class="bar-label">28.1K</div>
                                    </div>
                                </div>
                            </div>

                            <div class="chart-x-axis">
                                <div class="x-label">มกราคม</div>
                                <div class="x-label">กุมภาพันธ์</div>
                                <div class="x-label">มีนาคม</div>
                                <div class="x-label">เมษายน</div>
                                <div class="x-label">พฤษภาคม</div>
                                <div class="x-label">มิถุนายน</div>
                                <div class="x-label">กรกฎาคม</div>
                            </div>
                        </div>
                    </div>

                    <div class="positions-grid">
                        <div class="chart-card">
                            <div class="chart-header">
                                <div class="chart-title">หมวดหมู่ยอดนิยม</div>
                            </div>

                            <table class="stats-table">
                                <thead>
                                    <tr>
                                        <th>หมวดหมู่</th>
                                        <th>จำนวน</th>
                                        <th>การเข้าชม</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="highlight">นวนิยาย</td>
                                        <td>523</td>
                                        <td>45,621</td>
                                    </tr>
                                    <tr>
                                        <td class="highlight">วิทยาศาสตร์</td>
                                        <td>341</td>
                                        <td>32,548</td>
                                    </tr>
                                    <tr>
                                        <td class="highlight">คอมพิวเตอร์</td>
                                        <td>287</td>
                                        <td>28,754</td>
                                    </tr>
                                    <tr>
                                        <td class="highlight">ธุรกิจ</td>
                                        <td>256</td>
                                        <td>21,456</td>
                                    </tr>
                                    <tr>
                                        <td class="highlight">ประวัติศาสตร์</td>
                                        <td>198</td>
                                        <td>18,965</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="table-row">
                        <div class="table-card">
                            <div class="table-header">
                                <div class="table-title">รายการหนังสือล่าสุด</div>
                                <div class="table-actions">
                                    <div class="table-action">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <div class="table-action">
                                        <i class="fas fa-filter"></i>
                                    </div>
                                    <div class="table-action primary">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="table-content">
                                <table class="stats-table">
                                    <thead>
                                        <tr>
                                            <th>ชื่อหนังสือ</th>
                                            <th>ผู้แต่ง</th>
                                            <th>หมวดหมู่</th>
                                            <th>สถานะ</th>
                                            <th>ยอดเข้าชม</th>
                                            <th>ยอดดาวน์โหลด</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="book-row">
                                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                                    <div class="book-info">
                                                        <div class="book-title11">การเขียนโปรแกรม Python ฉบับสมบูรณ์</div>
                                                        <div class="book-author">สมชาย ใจดี</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>สมชาย ใจดี</td>
                                            <td>คอมพิวเตอร์</td>
                                            <td><span class="badge green">เผยแพร่</span></td>
                                            <td>3,542</td>
                                            <td>1,245</td>
                                            <td>
                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="book-row">
                                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                                    <div class="book-info">
                                                        <div class="book-title1">เศรษฐศาสตร์มหภาค</div>
                                                        <div class="book-author">มานี มานะ</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>มานี มานะ</td>
                                            <td>เศรษฐศาสตร์</td>
                                            <td><span class="badge blue">รอตรวจสอบ</span></td>
                                            <td>1,256</td>
                                            <td>634</td>
                                            <td>
                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="book-row">
                                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                                    <div class="book-info">
                                                        <div class="book-title1">ปรัชญาชีวิต</div>
                                                        <div class="book-author">วิชัย สุขใจ</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>วิชัย สุขใจ</td>
                                            <td>ปรัชญา</td>
                                            <td><span class="badge green">เผยแพร่</span></td>
                                            <td>2,875</td>
                                            <td>1,032</td>
                                            <td>
                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="book-row">
                                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                                    <div class="book-info">
                                                        <div class="book-title1">การออกแบบ UX/UI สำหรับผู้เริ่มต้น</div>
                                                        <div class="book-author">ปิยะ นวลจันทร์</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>ปิยะ นวลจันทร์</td>
                                            <td>คอมพิวเตอร์</td>
                                            <td><span class="badge amber">แก้ไข</span></td>
                                            <td>4,521</td>
                                            <td>2,346</td>
                                            <td>
                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="book-row">
                                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                                    <div class="book-info">
                                                        <div class="book-title1">ประวัติศาสตร์ไทยสมัยรัตนโกสินทร์</div>
                                                        <div class="book-author">สุนันทา ศรีวิไล</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>สุนันทา ศรีวิไล</td>
                                            <td>ประวัติศาสตร์</td>
                                            <td><span class="badge green">เผยแพร่</span></td>
                                            <td>3,124</td>
                                            <td>1,576</td>
                                            <td>
                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="pagination">
                                <div class="page-info">แสดง 1-5 จาก 238 รายการ</div>
                                <div class="page-controls">
                                    <button class="page-btn disabled"><i class="fas fa-angle-double-left"></i></button>
                                    <button class="page-btn disabled"><i class="fas fa-angle-left"></i></button>
                                    <button class="page-btn active">1</button>
                                    <button class="page-btn">2</button>
                                    <button class="page-btn">3</button>
                                    <button class="page-btn">4</button>
                                    <button class="page-btn">5</button>
                                    <button class="page-btn"><i class="fas fa-angle-right"></i></button>
                                    <button class="page-btn"><i class="fas fa-angle-double-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="position-card">
                <div class="position-header">
                    <div>
                        <div class="position-ticker">DELTA</div>
                        <div class="position-date">13 May 25</div>
                        <div class="position-badge" style="background-color: #dcfce7; color: #16a34a;">Performing</div>
                    </div>
                    <div class="position-price">
                        <div class="position-current">฿114.00</div>
                        <div class="position-change positive">+6.36%</div>
                    </div>
                </div>

                <div class="position-details">
                    <div class="detail-group">
                        <div class="detail-label">Entry Price</div>
                        <div class="detail-value">฿107.18</div>
                    </div>

                    <div class="detail-group">
                        <div class="detail-label">Shares</div>
                        <div class="detail-value">300</div>
                    </div>

                    <div class="detail-group">
                        <div class="detail-label">Total Value</div>
                        <div class="detail-value">฿34,200</div>
                    </div>

                    <div class="detail-group">
                        <div class="detail-label">P/L</div>
                        <div class="detail-value positive">฿2,046.08</div>
                    </div>
                </div>
            </div>
    </section>
</div>
<!-- JS -->
<script>
    // แสดงวันที่และเวลาปัจจุบัน
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        // รูปแบบวันที่ภาษาไทย
        document.getElementById('date').textContent = now.toLocaleDateString('th-TH', options);

        // รูปแบบเวลา
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();

        // เพิ่ม 0 นำหน้าหากตัวเลขเป็นหลักเดียว
        hours = hours < 10 ? '0' + hours : hours;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        document.getElementById('time').textContent = `${hours}:${minutes}:${seconds} น.`;
    }

    // อัพเดทเวลาทุกวินาที
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>
<script src="<?php echo BASE_URL; ?>/assets/js/modal-sign-out.js"></script>