<?php
require './models/AuthModel.php';
require './models/AuthLogModel.php';

class AuthController
{
    private $authModel;
    private $logModel;

    public function __construct($db)
    {
        $this->authModel = new LoginSystem($db);
        $this->logModel = new AuthLogModel($db);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

    }

    public function login()
    {
        // หากเข้าสู่ระบบแล้ว ไม่ให้เข้าหน้า Login
        if (!empty($_SESSION['user'])) {
            header("Location: /dashboard");
            exit;
        }

        loadView('', 'Auth/sign_in', ['pageTitle' => 'เข้าสู่ระบบ']);
    }

    public function signIn($username, $password)
    {
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'กรุณากรอก <span id="B">USERNAME และ PASSWORD</span>';
            $this->logModel->save(null, 'LOGIN_FAILED', 'EMPTY_FIELD');
            header('Location: /login');
            exit;
        }

        $user = $this->authModel->getUser($username, $password);

        if ($user) {
            // บันทึกข้อมูลผู้ใช้เข้าสู่ session
            $user['user_id'];

            $this->logModel->save($user['user_id'], 'LOGIN_SUCCESS', 'เข้าสู่ระบบสำเร็จ');
            header('Location: /dashboard');
        } else {
            $_SESSION['error'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            $this->logModel->save(null, 'LOGIN_FAILED', 'ข้อมูลไม่ถูกต้อง');
            header('Location: /login');
        }

        exit;
    }

    public function logout()
    {
        // ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
        if (!empty($_SESSION['adminLogin'])) {
            // บันทึก log การออกจากระบบสำหรับผู้ดูแลระบบ
            $userId = $_SESSION['adminLogin'];
            $this->logModel->save($userId, 'LOGOUT', 'ออกจากระบบ');
        }

        // ล้าง session
        session_unset();
        session_destroy();

        header('Location: /');
        exit;
    }


    public function checkUser()
    {
        $this->authModel->checkLogin(); // คุณสามารถเพิ่ม log ได้ถ้าต้องการตรวจสอบ Session
    }
}