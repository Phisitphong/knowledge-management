<?php

class AuthController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // public function login()
    // {
    //     // หากเข้าสู่ระบบแล้ว ไม่ให้เข้าหน้า Login
    //     if (!empty($_SESSION['user'])) {
    //         header("Location: /dashboard");
    //         exit;
    //     }

    //     loadView('', 'Auth/sign_in', ['pageTitle' => 'เข้าสู่ระบบ']);
    // }

    public function Login($username, $password)
    {
        // if (empty($username) || empty($password)) {
        //     $_SESSION['error'] = 'กรุณากรอก <span id="B">USERNAME และ PASSWORD</span>';

        //     $this->authService->Login($username, $password);

        //     header('Location: /login');
        //     exit;
        // }

        $user = $this->authService->Login($username, $password);

        if ($user) {
            $_SESSION['adminLogin'] = $user['user_id'];
            $_SESSION['success'] = 'เข้าสู่ระบบสำเร็จ';

            header('Location: /dashboard');
            exit;
        } else {
            header('Location: /login');
            exit;
        }
    }

    public function logout()
    {
        // ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
        if (!empty($_SESSION['adminLogin'])) {
            // บันทึก log การออกจากระบบสำหรับผู้ดูแลระบบ
            $userId = $_SESSION['adminLogin'];
            $this->authService->logout($userId);
        }

        // ล้าง session
        session_unset();
        session_destroy();

        header('Location: /');
        exit;
    }


    // public function checkUser()
    // {
    //     $this->authService->checkLogin(); // คุณสามารถเพิ่ม log ได้ถ้าต้องการตรวจสอบ Session
    // }
}