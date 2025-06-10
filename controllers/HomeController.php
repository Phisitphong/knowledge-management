<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/helpers/view.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

class HomeController
{
    public function index()
    {
        loadView('main', 'home/index', ['pageTitle' => 'หน้าหลักผู้ใช้ทั่วไป']);
    }

    public function share()
    {
        loadView('main', 'SharePage', ['pageTitle' => 'แชร์ไฟล์']);
    }

    public function login()
    {
        loadView('', 'Auth/sign_in', ['pageTitle' => 'เข้าสู่ระบบ']);
    }

    public function signout()
    {
        $database = new Database();
        $db = $database->conn;

        // สร้าง Model และ Service
        $authModel = new AuthModel($db);
        $logModel = new LogModel($db);
        $logService = new LogService($logModel);
        $authService = new AuthService($authModel, $logService);

        // สร้าง Controller
        $authController = new AuthController($authService);

        // เรียก logout
        $authController->logout();
    }



    // private function getUserByID($id)
    // {
    //     // ตัวอย่าง logic ดึง user จาก model
    //     $userModel = new UserModel();
    //     return $userModel->getByID($id);
    // }

} ?>

<!-- // public function viewPDF($file_id)
// {
// // แปลง $file_id เป็นชื่อไฟล์จริงจาก Database (ถ้ามี)
// $file_name = $file_id; // ชื่อไฟล์ที่ถูกต้อง

// // แก้ไขเส้นทางให้ถูกต้อง
// $base_dir = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/";

// // กำหนดเส้นทางไฟล์
// $file_path = $base_dir . $file_name;

// // ตรวจสอบว่าไฟล์มีอยู่จริงหรือไม่
// if (!file_exists($file_path)) {
// echo "ไม่พบไฟล์: " . $file_path; // พิมพ์เส้นทางที่ตรวจสอบเพื่อดูว่าเส้นทางถูกต้อง
// exit;
// }

// // อ่านไฟล์และแสดงให้ผู้ใช้
// header("Content-Type: application/pdf");
// header("Content-Disposition: inline; filename=\"" . basename($file_name) . "\"");
// header("X-Content-Type-Options: nosniff");
// header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Expires: 0");
// header("Connection: close");
// header("Accept-Ranges: none");

// readfile($file_path);
// exit;
// } -->