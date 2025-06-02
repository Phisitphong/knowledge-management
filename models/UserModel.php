<?php

class UserModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // เพิ่มข้อมูลผู้ใช้ใหม่
    public function createUser($data)
    {
        $user_id = rand(10000, 99999); // สร้าง user_id ด้วย uniqid() และตัดให้เหลือ 5 ตัว
        $query = "INSERT INTO users (user_id, username, password, title, firstname, lastname, urole, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);

        $stmt->execute([
            $user_id,
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT), // Hash password
            $data['title'],
            $data['firstname'],
            $data['lastname'],
            $data['urole'],
            $data['status']
        ]);

        // คืนค่า user_id ที่สร้างขึ้น
        return $user_id;
    }


    // ดึงข้อมูลผู้ใช้ทั้งหมด
    public function getAllUsers()
    {
        $query = "SELECT * FROM users";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll();

        return $result;
    }

    // ดึงข้อมูลผู้ใช้ตาม ID
    public function getUserById($id)
    {
        $query = "SELECT * FROM users WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAdminById($admin)
    {
        $query = "SELECT * FROM users WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$admin]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // อัปเดตข้อมูลผู้ใช้
    public function updateUser($dataID, $data)
    {
        // กำหนดค่าพารามิเตอร์เริ่มต้น (ไม่รวม password)
        $params = [
            'username' => $data['username'],
            'title' => $data['title'],
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'urole' => $data['urole'],
            'status' => $data['status']
        ];

        $params['user_id'] = $dataID; // เพิ่ม ID เป็นพารามิเตอร์

        // ตรวจสอบว่ามีการเปลี่ยนรหัสผ่านหรือไม่
        $passwordUpdateQuery = '';
        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $passwordUpdateQuery = ", password = :password";
            $params['password'] = $hashedPassword;
        }

        // คำสั่ง SQL สำหรับอัปเดตข้อมูล
        $sql = "UPDATE users 
                SET username = :username, 
                    title = :title, 
                    firstname = :firstname, 
                    lastname = :lastname, 
                    urole = :urole,
                    status = :status
                    $passwordUpdateQuery 
                WHERE user_id = :user_id";

        // เตรียมและดำเนินการคำสั่ง SQL
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }


    // ลบผู้ใช้ตาม ID
    public function deleteUser($id)
    {
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }

    // บันทึกประวัติการจัดการบัญชี
    public function saveUserLog($data)
    {
        $log_Content = json_encode([
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'urole' => $data['urole'],
            'status' => $data['status'],
        ], JSON_UNESCAPED_UNICODE);

        $created_at = date("Y-m-d H:i:s"); // กำหนดค่าเวลาปัจจุบัน

        $sql = $this->db->prepare("INSERT INTO logs_management_users (logs_content, created_at) VALUES (:logs_content, :created_at)");
        $sql->bindParam(":logs_content", $log_Content);
        $sql->bindParam(":created_at", $created_at);

        return $sql->execute(); // ทำการ execute และ return ผลลัพธ์
    }

    // ดึงประวัติการจัดการบัญชี
    public function getLogsUsers()
    {
        $query = "SELECT * FROM logs_management_users ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll();

        return $result;
    }
}
