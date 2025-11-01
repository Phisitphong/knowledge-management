<?php

class UserModel
{
    private $db;

    private $table = 'users'; // กำหนดชื่อตารางที่ใช้

    public function __construct($db)
    {
        $this->db = $db;
    }

    // ฟังก์ชันดึงข้อมูลหนังสือแบบแบ่งหน้า
    public function getPaginatedUsers($limit, $offset, $search = null, $type= null)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        $params = [];

        if ($search) {
            $query .= " AND firstname LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        if ($type) {
            $query .= " AND urole = :type";
            $params[':type'] = $type;
        }

        $query .= " ORDER BY last_modified DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // นับจำนวนหนังสือทั้งหมด (ใช้กับการแบ่งหน้า)
    public function countUsers()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        $params = [];

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int) $result['total'] : 0;
    }

    // เพิ่มข้อมูลผู้ใช้ใหม่
    public function createUser($data)
    {
        $user_id = $this->getNextAvailableUserId(); // แก้จาก rand() เป็นฟังก์ชันที่คำนวณ id ที่ว่าง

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

        return $user_id;
    }

    // ฟังก์ชันหาค่า user_id ถัดไปแบบไม่ข้ามเลข
    private function getNextAvailableUserId()
    {
        $startId = 10001;

        // ดึง user_id ทั้งหมดที่มีอยู่ในระบบ (เรียงจากน้อยไปมาก)
        $stmt = $this->db->query("SELECT user_id FROM {$this->table} ORDER BY user_id ASC");
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $nextId = $startId;
        foreach ($ids as $id) {
            if ((int) $id !== $nextId) {
                break; // เจอช่องว่าง -> ใช้อันนี้เลย
            }
            $nextId++;
        }

        return $nextId;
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

    public function getAuthLogsByUserId($userId)
    {
        $stmt = $this->db->prepare("SELECT 'auth' AS log_type, * FROM auth_logs WHERE user_id = :id");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookLogsByUserId($userId)
    {
        $stmt = $this->db->prepare("SELECT 'book' AS log_type, * FROM book_logs WHERE user_id = :id");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserLogsByUserId($userId)
    {
        $stmt = $this->db->prepare("SELECT 'user' AS log_type, * FROM user_logs WHERE user_id = :id");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        $query = "DELETE FROM users WHERE user_id = ?";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }
}
