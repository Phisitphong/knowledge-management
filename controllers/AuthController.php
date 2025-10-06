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

    public function login($username, $password)
    {
        $result = $this->authService->login($username, $password);

        if ($result['success']) {
            $_SESSION['adminLogin'] = $result['user']['user_id'];
            $_SESSION['urole'] = $result['user']['urole'];
            $_SESSION['login_success'] = true;

            header('Location: /dashboard');
        } else {
            $_SESSION['error'] = $result['message'];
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