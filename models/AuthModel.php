<?php

class LoginSystem
{
    private $conn;
    private $table = 'users';


    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getUser($username, $password)
    {
        try {
            $check_data = $this->conn->prepare("SELECT * FROM {$this->table} WHERE username = :username");
            $check_data->bindParam(":username", $username);
            $check_data->execute();
            $user = $check_data->fetch(PDO::FETCH_ASSOC);

            if ($check_data->rowCount() > 0) {
                if (password_verify($password, $user['password'])) {
                    if ((int)$user['urole'] === 1) {
                        $_SESSION['adminLogin'] = $user['id'];
                        $_SESSION['success'] = 'เรียบร้อย';
                        header('Location: /dashboard');
                        exit;
                    } else {
                        $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้';
                        header('Location: /login');
                        exit;
                    }
                } else {
                    $_SESSION['error'] = 'รหัสผ่านผิด';
                    header('Location: /login');
                    exit;
                }
            } else {
                $_SESSION['error'] = 'ไม่มีข้อมูลในระบบ';
                header('Location: /login');
                exit;
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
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
