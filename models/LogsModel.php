<?php
class LogModel
{
    private $db;

    private $table = 'books_logs'; // ชื่อของตารางที่ใช้เก็บ Log ของการจัดการหนังสือ

    public function __construct($database)
    {
        $this->db = $database;
    }

    // บันทึกประวัติการเข้าสู่ระบบ
    public function LoginLog($user_id, $action, $data)
    {
        try {
            // ลบค่าที่ไม่จำเป็นออกจาก Log เช่น password, create_at
            unset($data['password'], $data['create_at']);

            $log_content = json_encode($data, JSON_UNESCAPED_UNICODE);
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

            $sql = "INSERT INTO users_logs (user_id, log_action, log_details, ip_address, user_agent, log_date) 
                    VALUES (:user_id, :log_action, :log_details,:ip_address, :user_agent, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":log_action", $action);
            $stmt->bindParam(":log_details", $log_content);
            // $stmt->bindParam(":logs_status", $logs_status);
            $stmt->bindParam(":ip_address", $ip_address);
            $stmt->bindParam(":user_agent", $user_agent);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // บันทึกประวัติการจัดการบัญชี
    public function saveUserLog($user_id, $action, $oldData, $data)
    {
        try {
            $log_content = json_encode($data, JSON_UNESCAPED_UNICODE);

            $old_log_content = json_encode($oldData, JSON_UNESCAPED_UNICODE);


            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

            $sql = "INSERT INTO users_logs (user_id, log_action, log_details, log_newdetails, ip_address, user_agent, log_date) 
                    VALUES (:user_id, :log_action, :log_details, :log_newdetails,:ip_address, :user_agent, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":log_action", $action);
            $stmt->bindParam(":log_details", $old_log_content);
            $stmt->bindParam(":log_newdetails", $log_content);
            $stmt->bindParam(":ip_address", $ip_address);
            $stmt->bindParam(":user_agent", $user_agent);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // บันทึกประวัติการจัดการหนังสือ
    public function saveBookLog($data, $action)
    {
        try {
            $log_content = json_encode($data, JSON_UNESCAPED_UNICODE);

            $sql = "INSERT INTO books_logs (log_action, log_bookname, log_details, log_date) 
                    VALUES (:log_action, :log_bookname, :log_olddetails, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":log_action", $action);
            $stmt->bindParam(":log_bookname", $data['book_name']);
            $stmt->bindParam(":log_olddetails", $log_content);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันบันทึก Log การจัดการหนังสือแบบอัพเดท
    public function saveBookLogUpdate($data, $action, $oldData)
    {
        try {
            $log_content = json_encode($data, JSON_UNESCAPED_UNICODE);
            $old_log_content = json_encode($oldData, JSON_UNESCAPED_UNICODE);

            $sql = "INSERT INTO books_logs (log_action, log_bookname, log_details, log_newdetails, log_date) 
                    VALUES (:log_action, :log_bookname, :log_details, :log_newdetails, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":log_bookname", $data['book_name']);
            $stmt->bindParam(":log_action", $action);
            $stmt->bindParam(":log_details", $old_log_content);
            $stmt->bindParam(":log_newdetails", $log_content);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันเรียกดู Log ทั้งหมด
    public function getUserLogs()
    {
        try {
            $sql = "SELECT * FROM users_logs ORDER BY log_date DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันเรียกดู Log ของผู้ใช้
    public function getUserLogsByID($user_id)
    {
        try {
            $sql = "SELECT * FROM users_logs WHERE user_id = :user_id ORDER BY log_date DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ค้นหาข้อมูล LogUsers
    public function searchLogs($search)
    {
        try {
            $sql = "SELECT * FROM users_logs WHERE log_details LIKE :search ORDER BY log_date DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันดึงข้อมูล Log ของการจัดการหนังสือทั้งหมด
    public function getAllBookLogs()
    {
        try {
            $sql = "SELECT * FROM books_logs ORDER BY log_date DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    public function getBooksLog_BySearchAndAction($search, $action)
    {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE 1"; // เริ่มจาก 1 เพื่อความยืดหยุ่นในการต่อ AND

            $params = [];

            if (!empty($search)) {
                $query .= " AND log_bookname LIKE :book_name";
                $params[':book_name'] = '%' . $search . '%';
            }

            if (!empty($action)) {
                $query .= " AND LOWER(log_action) = :log_action";
                $params[':log_action'] = strtolower($action); // ใช้ lowercase ทั้งสองฝั่ง
            }

            $query .= " ORDER BY log_date DESC";

            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันค้นหาข้อมูล Log ของการจัดการผู้ใช้
    public function searchUserLogs($search = null, $action = null)
    {
        try {
            $sql = "SELECT * FROM users_logs WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND log_details LIKE :search";
                $params[':search'] = '%' . $search . '%';
            }

            if ($action) {
                $sql .= " AND log_action = :action";
                $params[':action'] = strtoupper($action);
            }

            $sql .= " ORDER BY log_date DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }
}
