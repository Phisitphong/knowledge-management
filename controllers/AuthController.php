<?php
require './models/AuthModel.php';

class AuthController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new LoginSystem($db);
    }

    public function signIn($username, $password)
    {
        if (empty($username) && empty($password)) {
            $_SESSION['error'] = 'กรุณากรอก<span id= B> USERNAME และ PASSWORD ก่อนเข้าใช้งาน</span>';
            header('Location: /login');
            exit;
        } elseif (empty($username)) {
            $_SESSION['error'] = 'กรุณากรอก<span id= B> USERNAME</span>';
            header('Location: /login');
            exit;
        } elseif (empty($password)) {
            $_SESSION['error'] = 'กรุณากรอก<span id= B> PASSWORD</span>';
            header('Location: /login');
            exit;
        } else {
            $this->model->getUser($username, $password);
        }
    }

    public function logout()
    {
        session_start();
        unset($_SESSION['admin_login']);
        header('Location: /');
        session_destroy();
        exit;
    }

    public function checkUser()
    {
        $this->model->checkLogin();
    }
    public function login()
    {
        session_start();
        // ถ้าล็อกอินแล้ว ไม่ต้องเข้า login ซ้ำ
        if (!empty($_SESSION['user'])) {
            header("Location: /dashboard");
            exit;
        }
    
        loadView('', 'Auth/sign_in', ['pageTitle' => 'เข้าสู่ระบบ']);
    }
    
    public function loginSubmit()
    {
        session_start();
        // สมมุติ login สำเร็จ
        $_SESSION['user'] = ['id' => 1, 'role' => 'admin'];
        header("Location: /dashboard");
        exit;
    }
}