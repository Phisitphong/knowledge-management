<?php
class LogModel
{
    private $db;
    private $tableUserLog = 'user_logs';
    private $tableBookLog = 'book_logs';
    private $tableAuthLog = 'auth_logs';

    public function __construct($db)
    {
        $this->db = $db;
    }

    // บันทึกประวัติการเข้าสู่ระบบ
    public function saveAuthLog(array $data)
    {
        try {
            $sql = "INSERT INTO auth_logs (user_id, log_action, log_status, log_message, ip_address, user_agent, log_date) 
                    VALUES (:user_id, :log_action, :log_status, :log_message, :ip_address, :user_agent, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":user_id", $data['user_id']);
            $stmt->bindParam(":log_action", $data['action']);
            $stmt->bindParam(":log_status", $data['status']);
            $stmt->bindParam(":log_message", $data['message']);
            $stmt->bindParam(":ip_address", $data['ip_address']);
            $stmt->bindParam(":user_agent", $data['user_agent']);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    public function saveUserLog(array $data)
    {
        try {
            $oldData = $data['old_data'] ?? null;
            $newData = $data['new_data'] ?? null;

            error_log("OLD DATA: " . print_r($oldData, true));
            error_log("NEW DATA: " . print_r($newData, true));

            if (is_array($oldData)) {
                unset($oldData['id'], $oldData['create_at'], $oldData['last_modified']);
            } else {
                $oldData = null;
            }

            $log_content = json_encode($newData, JSON_UNESCAPED_UNICODE);
            $old_log_content = json_encode($oldData, JSON_UNESCAPED_UNICODE);

            if ($log_content === false) {
                error_log("JSON encode (new) error: " . json_last_error_msg());
            }
            if ($old_log_content === false) {
                error_log("JSON encode (old) error: " . json_last_error_msg());
            }

            $sql = "INSERT INTO users_logs
        (user_id, action_by, log_action, log_status, log_message, log_details, log_newdetails, ip_address, user_agent, log_date) 
        VALUES 
        (:user_id, :action_by, :log_action, :log_status, :log_message, :log_details, :log_newdetails, :ip_address, :user_agent, NOW())";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":user_id", $data['user_id']);
            $stmt->bindParam(":action_by", $data['action_by']);
            $stmt->bindParam(":log_action", $data['action']);
            $stmt->bindParam(":log_status", $data['status']);
            $stmt->bindParam(":log_message", $data['message']);
            $stmt->bindParam(":log_details", $old_log_content);
            $stmt->bindParam(":log_newdetails", $log_content);
            $stmt->bindParam(":ip_address", $data['ip_address']);
            $stmt->bindParam(":user_agent", $data['user_agent']);

            $success = $stmt->execute();
            if (!$success) {
                error_log("INSERT failed: " . implode(" | ", $stmt->errorInfo()));
            }

            // อัปเดตเวลาแก้ไข
            $stmtUpdate = $this->db->prepare("UPDATE users SET last_modified = NOW() WHERE id = :user_id");
            $stmtUpdate->bindParam(":user_id", $data['user_id']);

            return $stmtUpdate->execute();

        } catch (PDOException $e) {
            error_log("Exception: " . $e->getMessage());
            return false;
        }
    }

    // บันทึกประวัติการจัดการหนังสือ
    public function saveBookLog(array $data)
    {
        try {

            // ลบค่าที่ไม่จำเป็นออกจาก Log เช่น id, create_at, last_modified
            unset($oldData['id'], $oldData['views'], $oldData['downloads']);

            $log_content = json_encode($data, JSON_UNESCAPED_UNICODE);
            $old_log_content = json_encode($$data, JSON_UNESCAPED_UNICODE);


            $sql = "INSERT INTO books_logs (log_action, log_bookname, log_details, log_newdetails, log_date) 
                    VALUES (:log_action, :log_bookname, :log_details, :log_newdetails, NOW())";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":log_action", $data['action']);
            $stmt->bindParam(":log_bookname", $data['book_name']);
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
            $query = "SELECT * FROM " . $this->tableBookLog . " WHERE 1"; // เริ่มจาก 1 เพื่อความยืดหยุ่นในการต่อ AND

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
