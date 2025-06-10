<!-- หน้าแสดงประวัติการเข้าสู่ระบบ -->
<style>
    .log-container {
        max-width: 1200px;
        margin: 0 auto;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
    }

    .log-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .log-table th,
    .log-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }

    .log-table th {
        background-color: #f8f9fa;
        font-weight: 500;
    }

    .log-header {
        margin-bottom: 20px;
    }

    h1 {
        color: #333;
        font-size: 24px;
        margin: 0;
    }
</style>
<div class="log-container">
    <div class="log-header">
        <h1>ประวัติการเข้าสู่ระบบ</h1>
    </div>

    <table class="log-table">
        <thead>
            <tr>
                <th>วันที่</th>
                <th>ชื่อ นามสกุล</th>
                <th>การทำ สถานะ</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO: เพิ่มการดึงข้อมูลจากฐานข้อมูล
            // ตัวอย่างข้อมูล
            $logs = [
                ['datetime' => '2024-01-20 10:30:15', 'username' => 'user1', 'status' => 'สำเร็จ', 'ip' => '192.168.1.1'],
                ['datetime' => '2024-01-20 09:15:00', 'username' => 'user2', 'status' => 'ไม่สำเร็จ', 'ip' => '192.168.1.2']
            ];

            foreach ($logs as $log) {
                echo "<tr>";
                echo "<td>{$log['datetime']}</td>";
                echo "<td>{$log['username']}</td>";
                echo "<td>{$log['status']}</td>";
                echo "<td>{$log['ip']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>