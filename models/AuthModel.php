<?php

class AuthModel
{
    private $conn;
    private $table = 'users';


    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function getUserByUsername(string $username): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT user_id, username, password, urole, status FROM {$this->table} WHERE username = :username"
        );
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }


    public function getUser($username, $password)
    {
        try {
            // ตรวจสอบ input parameters
            if (empty($username) || empty($password)) {
                $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
                return ['error' => 'empty_fields', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน'];
            }

            // Query เพื่อดึงข้อมูลผู้ใช้
            $stmt = $this->conn->prepare("SELECT user_id, username, password, urole, status FROM {$this->table} WHERE username = :username");
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ตรวจสอบว่าพบผู้ใช้หรือไม่
            if (!$user) {
                $_SESSION['error'] = 'ไม่พบชื่อผู้ใช้ในระบบ';
                return ['error' => 'user_not_found', 'message' => 'ไม่พบชื่อผู้ใช้ในระบบ'];
            }

            // ตรวจสอบรหัสผ่าน
            if (!password_verify($password, $user['password'])) {
                $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';
                return [
                    'error' => 'invalid_password',
                    'message' => 'รหัสผ่านไม่ถูกต้อง',
                    'user_id' => $user['user_id']
                ];
            }

            // ตรวจสอบสถานะบัญชี
            if ((int) $user['status'] === 2) {
                $_SESSION['error'] = 'บัญชีของคุณถูกระงับ กรุณาติดต่อผู้ดูแลระบบ';
                return [
                    'error' => 'account_suspended',
                    'message' => 'บัญชีของคุณถูกระงับ กรุณาติดต่อผู้ดูแลระบบ'
                ];
            }

            // ตรวจสอบสิทธิ์ admin
            if ((int) $user['urole'] !== 1) {
                $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้';
                return [
                    'error' => 'insufficient_privileges',
                    'message' => 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้'
                ];
            }

            // สร้าง session และส่งคืนข้อมูลผู้ใช้
            $_SESSION['adminLogin'] = $user['user_id'];

            return [
                'success' => true,
                'user' => $this->formatUserData($user)
            ];

        } catch (PDOException $e) {
            error_log("Database error in getUser: " . $e->getMessage());
            $_SESSION['error'] = 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่อีกครั้ง';
            return ['error' => 'database_error', 'message' => 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่อีกครั้ง'];
        }
    }

    /**
     * ตรวจสอบว่าผู้ใช้เป็น admin ที่ active หรือไม่
     */

    private function isValidAdminUser($user)
    {
        $isAdmin = (int) $user['urole'] === 1;
        $isActive = (int) $user['status'] === 1; // active
        return $isAdmin && $isActive;
    }


    /**
     * จัดรูปแบบข้อมูลผู้ใช้สำหรับส่งคืน
     */
    private function formatUserData($user)
    {
        return [
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'urole' => (int) $user['urole'],
            'status' => (int) $user['status']
        ];
    }

    public function checkLogin()
    {
        try {
            if (!isset($_SESSION['adminLogin'])) {
                return false;
            }

            $user_id = $_SESSION['adminLogin'];
            $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            return false;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
