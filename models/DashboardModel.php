<?php
class DashboardModel
{
    private $conn;
    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }
    // ดึงจำนวนหนังสือทั้งหมด
    public function getTotalBooks()
    {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM books");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    // ดึงจำนวนยอดเข้าชมทั้งหมด
    public function getTotalViews()
    {
        $stmt = $this->conn->query("SELECT SUM(views) as total_views FROM books");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_views'] ?? 0;
    }

    // ดึงจำนวนดาวน์โหลดทั้งหมด
    public function getTotalDownloads()
    {
        $stmt = $this->conn->query("SELECT SUM(downloads) as total_downloads FROM books");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_downloads'] ?? 0;
    }

    // ดึงจำนวนบัญชีผู้ดูแลทั้งหมด (urole = 1)
    public function getTotalAdmins()
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_admins FROM users WHERE urole = 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_admins'] ?? 0;
    }
}
