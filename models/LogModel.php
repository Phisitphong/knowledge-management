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
            $stmtUpdate = $this->db->prepare("UPDATE users SET last_modified = NOW() WHERE user_id = :user_id");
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
            $oldData = $data['old_data'] ?? null;
            $newData = $data['new_data'] ?? null;

            if (is_array($oldData)) {
                unset($oldData['id'], $oldData['create_at'], $oldData['last_modified'], $oldData['views'], $oldData['downloads']);
            } else {
                $oldData = null;
            }

            // เตรียมตัวแปรให้ bind ได้
            $log_action = $data['action'];
            $log_status = $data['status'];
            $log_book_id = $data['book_id'];
            $log_action_by = $data['action_by'] ?? null;

            $log_newdetails = json_encode($newData, JSON_UNESCAPED_UNICODE);
            $log_details = json_encode($oldData, JSON_UNESCAPED_UNICODE);

            $sql = "INSERT INTO books_logs 
                    (log_book_id, log_action, log_status, log_details, log_newdetails, log_action_by, log_date) 
                VALUES 
                    (:log_book_id, :log_action, :log_status, :log_details, :log_newdetails, :log_action_by, NOW())";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":log_action", $log_action);
            $stmt->bindParam(":log_status", $log_status);
            $stmt->bindParam(":log_book_id", $log_book_id);
            $stmt->bindParam(":log_details", $log_details);
            $stmt->bindParam(":log_newdetails", $log_newdetails);
            $stmt->bindParam(":log_action_by", $log_action_by);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return false;
        }
    }

    public function getLogs(string $table, int $userId): array
    {
        // กำหนด column ให้ตรงกับตาราง
        $column = match ($table) {
            'books_logs' => 'action_by',
            'users_logs' => 'log_action_by',
            'auth_logs' => 'user_id',
            default => 'user_id',
        };

        $sql = "SELECT * FROM $table WHERE $column = :user_id ORDER BY log_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // // LogModel.php
    // public function getPaginatedAuthLogs($limit, $offset, $search = null)
    // {
    //     try {
    //         $sql = "
    //         SELECT al.*, u.title, u.firstname, u.lastname
    //         FROM auth_logs al
    //         LEFT JOIN users u ON al.user_id = u.user_id
    //         WHERE 1=1
    //     ";

    //         if ($search) {
    //             $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
    //         }

    //         $sql .= " ORDER BY al.log_date DESC LIMIT :limit OFFSET :offset";

    //         $stmt = $this->db->prepare($sql);

    //         if ($search) {
    //             $like = "%$search%";
    //             $stmt->bindParam(':search', $like, PDO::PARAM_STR);
    //         }

    //         $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    //         $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

    //         $stmt->execute();
    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     } catch (PDOException $e) {
    //         error_log("Log Error: " . $e->getMessage());
    //         return [];
    //     }
    // }
    // AuthLogs
    public function getPaginatedAuthLogs($limit, $offset, $search = null, $action = null, $status = null)
    {
        try {
            $sql = "
            SELECT al.*, u.title, u.firstname, u.lastname
            FROM auth_logs al
            LEFT JOIN users u ON al.user_id = u.user_id
            WHERE 1=1
        ";

            // กรองด้วยชื่อ
            if ($search) {
                $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
            }

            // กรองด้วยการกระทำ เช่น LOGIN, LOGOUT
            if ($action) {
                $sql .= " AND al.log_action = :action";
            }

            // กรองด้วยสถานะ เช่น SUCCESS, FAILED
            if ($status) {
                $sql .= " AND al.log_status = :status";
            }

            $sql .= " ORDER BY al.log_date DESC LIMIT :limit OFFSET :offset";

            $stmt = $this->db->prepare($sql);

            // bind ค่าตามตัวกรองที่มี
            if ($search) {
                $like = "%$search%";
                $stmt->bindParam(':search', $like, PDO::PARAM_STR);
            }
            if ($action) {
                $stmt->bindParam(':action', $action, PDO::PARAM_STR);
            }
            if ($status) {
                $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            }

            // bind limit และ offset สำหรับการแบ่งหน้า
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return [];
        }
    }


    // public function countAuthLogs($search = null)ง
    // {
    //     try {
    //         $sql = "SELECT COUNT(*) FROM auth_logs al LEFT JOIN users u ON al.user_id = u.user_id WHERE 1=1";

    //         if ($search) {
    //             $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
    //         }

    //         $stmt = $this->db->prepare($sql);

    //         if ($search) {
    //             $like = "%$search%";
    //             $stmt->bindParam(':search', $like, PDO::PARAM_STR);
    //         }

    //         $stmt->execute();
    //         return (int) $stmt->fetchColumn();

    //     } catch (PDOException $e) {
    //         error_log("Count Log Error: " . $e->getMessage());
    //         return 0;
    //     }
    // }

    public function countAuthLogs($search = null, $action = null, $status = null)
    {
        try {
            $sql = "
            SELECT COUNT(*)
            FROM auth_logs al
            LEFT JOIN users u ON al.user_id = u.user_id
            WHERE 1=1
        ";

            // เงื่อนไขเดียวกับฟังก์ชันดึงข้อมูล
            if ($search) {
                $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
            }
            if ($action) {
                $sql .= " AND al.log_action = :action";
            }
            if ($status) {
                $sql .= " AND al.log_status = :status";
            }

            $stmt = $this->db->prepare($sql);

            if ($search) {
                $like = "%$search%";
                $stmt->bindParam(':search', $like, PDO::PARAM_STR);
            }
            if ($action) {
                $stmt->bindParam(':action', $action, PDO::PARAM_STR);
            }
            if ($status) {
                $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            }

            $stmt->execute();
            return (int) $stmt->fetchColumn();

        } catch (PDOException $e) {
            error_log("Count Log Error: " . $e->getMessage());
            return 0;
        }
    }
    public function getUserLogsByID($user_id)
    {
        try {
            $sql = "
            SELECT 
                ul.*, 
                u.title, 
                u.firstname, 
                u.lastname 
            FROM users_logs ul
            LEFT JOIN users u ON ul.user_id = u.user_id
            WHERE ul.user_id = :user_id
            ORDER BY ul.log_date DESC
        ";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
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

    function getPaginatedBookLogs($page, $search, $action, $startDate, $endDate)
    {
        $params = [];
        $sql = "SELECT * FROM books_logs WHERE 1=1";

        // กรองด้วย startDate ถ้ามี
        if (!empty($startDate)) {
            // เพิ่มเวลาเริ่มต้นของวัน
            $sql .= " AND log_date >= :startDate";
            $params[':startDate'] = $startDate . ' 00:00:00';
        }

        // กรองด้วย endDate ถ้ามี
        if (!empty($endDate)) {
            // เพิ่มเวลาสิ้นสุดของวัน
            $sql .= " AND log_date <= :endDate";
            $params[':endDate'] = $endDate . ' 23:59:59';
        }

        // ตัวอย่างกรอง action
        if (!empty($action)) {
            $sql .= " AND log_action = :action";
            $params[':action'] = strtoupper($action);
        }

        // ตัวอย่างกรอง search (ชื่อหนังสือ หรือ ผู้ดูแล)
        if (!empty($search)) {
            $sql .= " AND (log_bookname LIKE :search OR log_action_by LIKE :search)";
            $params[':search'] = "%$search%";
        }

        // order by ล่าสุดก่อน
        $sql .= " ORDER BY log_date DESC";

        // LIMIT OFFSET สำหรับ pagination (สมมติ 20 รายการต่อหน้า)
        $limit = 2;
        $offset = ($page - 1) * $limit;
        $sql .= " LIMIT $limit OFFSET $offset";

        // เตรียม statement และ bind params
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countBookLogs($search = null, $action = null, $startDate = null, $endDate = null)
    {
        try {
            // แก้ชื่อ table ให้ถูกต้อง
            $sql = "SELECT COUNT(*) FROM books_logs WHERE 1=1";

            if ($search) {
                $sql .= " AND (log_bookname LIKE :book_name OR log_action_by LIKE :book_name)";
            }

            if ($action) {
                $sql .= " AND log_action = :log_action";
            }

            // เพิ่มเวลาให้กับวันที่เหมือนในฟังก์ชัน getPaginatedBookLogs
            if (!empty($startDate) && !empty($endDate)) {
                $sql .= " AND log_date BETWEEN :start_date AND :end_date";
            } elseif (!empty($startDate)) {
                $sql .= " AND log_date >= :start_date";
            } elseif (!empty($endDate)) {
                $sql .= " AND log_date <= :end_date";
            }

            $stmt = $this->db->prepare($sql);

            if ($search) {
                $like = "%$search%";
                $stmt->bindValue(':book_name', $like, PDO::PARAM_STR);
            }

            if ($action) {
                $stmt->bindValue(':log_action', strtoupper($action), PDO::PARAM_STR);
            }

            if (!empty($startDate) && !empty($endDate)) {
                // เพิ่มเวลา 00:00:00 และ 23:59:59 ให้กับวันที่
                $stmt->bindValue(':start_date', $startDate . ' 00:00:00', PDO::PARAM_STR);
                $stmt->bindValue(':end_date', $endDate . ' 23:59:59', PDO::PARAM_STR);
            } elseif (!empty($startDate)) {
                $stmt->bindValue(':start_date', $startDate . ' 00:00:00', PDO::PARAM_STR);
            } elseif (!empty($endDate)) {
                $stmt->bindValue(':end_date', $endDate . ' 23:59:59', PDO::PARAM_STR);
            }

            $stmt->execute();
            return (int) $stmt->fetchColumn();

        } catch (PDOException $e) {
            error_log("Count Log Error: " . $e->getMessage());
            return 0;
        }
    }


    // ฟังก์ชันสำหรับดึงข้อมูล Log_Users
    public function getPaginatedUserLogs($limit, $offset, $search = null, $action = null, $status = null)
    {
        try {
            $sql = "
            SELECT ul.*, u.title, u.firstname, u.lastname
            FROM users_logs ul
            LEFT JOIN users u ON ul.user_id = u.user_id
            WHERE 1=1
        ";

            // กรองด้วยชื่อผู้ใช้
            if ($search) {
                $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
            }

            // กรองด้วยการกระทำ เช่น CREATE, UPDATE, DELETE
            if ($action) {
                $sql .= " AND ul.log_action = :action";
            }

            // กรองด้วยสถานะ เช่น SUCCESS, FAILED
            if ($status) {
                $sql .= " AND ul.log_status = :status";
            }

            $sql .= " ORDER BY ul.log_date DESC LIMIT :limit OFFSET :offset";

            $stmt = $this->db->prepare($sql);

            // bind ค่าตามตัวกรองที่มี
            if ($search) {
                $like = "%$search%";
                $stmt->bindParam(':search', $like, PDO::PARAM_STR);
            }
            if ($action) {
                $stmt->bindParam(':action', $action, PDO::PARAM_STR);
            }
            if ($status) {
                $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            }

            // bind limit และ offset สำหรับการแบ่งหน้า
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Log Error: " . $e->getMessage());
            return [];
        }
    }

    // นับจำนวน Log_Users ทั้งหมด
    public function countUserLogs($search = null, $action = null, $status = null)
    {
        try {
            $sql = "
            SELECT COUNT(*)
            FROM users_logs ul
            LEFT JOIN users u ON ul.user_id = u.user_id
            WHERE 1=1
        ";

            // กรองด้วยชื่อผู้ใช้
            if ($search) {
                $sql .= " AND (u.firstname LIKE :search OR u.lastname LIKE :search)";
            }

            // กรองด้วยการกระทำ เช่น CREATE, UPDATE, DELETE
            if ($action) {
                $sql .= " AND ul.log_action = :action";
            }

            // กรองด้วยสถานะ เช่น SUCCESS, FAILED
            if ($status) {
                $sql .= " AND ul.log_status = :status";
            }

            $stmt = $this->db->prepare($sql);

            // bind ค่าตามตัวกรองที่มี
            if ($search) {
                $like = "%$search%";
                $stmt->bindParam(':search', $like, PDO::PARAM_STR);
            }
            if ($action) {
                $stmt->bindParam(':action', $action, PDO::PARAM_STR);
            }
            if ($status) {
                $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            }

            $stmt->execute();
            return (int) $stmt->fetchColumn();

        } catch (PDOException $e) {
            error_log("Count Log Error: " . $e->getMessage());
            return 0;
        }
    }
}
