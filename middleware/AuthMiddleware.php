<?php
class AuthMiddleware
{
    public function handle()
    {
        // ตัวอย่างเช็ค session ว่าล็อกอินไหม
        if (!isset($_SESSION['adminLogin'])) {
            header('Location: /login'); // ✅ Redirect อย่างถูกต้อง
            exit;
        }
        return true; // ✅ อนุญาตให้เข้าถึง
    }
}
