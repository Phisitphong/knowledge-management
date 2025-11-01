<?php

class LogsController
{

    private $logModel;

    public function __construct($db)
    {
        $this->logModel = new LogModel($db);
    }

    // ฟังก์ชันสำหรับเรียกดู Log_Books
    public function getPaginatedBookLogs($page = 1, $search = null, $action = null, $startDate = null, $endDate = null)
    {
        $limit = 20;
        $offset = ($page - 1) * $limit;

        // ส่งพารามิเตอร์วันที่เพิ่มไปด้วย
        $logs = $this->logModel->getPaginatedBookLogs($page, $search, $action, $startDate, $endDate);

        $total = $this->logModel->countBookLogs($search, $action, $startDate, $endDate);

        $totalPages = ceil($total / $limit);

        return [
            'logs' => $logs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRecords' => $total,
            'search' => $search,
            'action' => $action,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }

    // ฟังก์ชันสำหรับเรียกดู Log_Users
    public function getPaginatedUserLogs($page = 1, $search = null, $action = null, $startDate = null, $endDate = null)
    {
        $limit = 20; // จำนวนรายการต่อหน้า
        $offset = ($page - 1) * $limit;

        // ดึงรายการ log พร้อมตัวกรอง
        $logs = $this->logModel->getPaginatedUserLogs($limit, $offset, $search, $action);

        // นับจำนวน log ทั้งหมด (ใช้กรองเหมือนกัน)
        $total = $this->logModel->countUserLogs($search, $action);

        // คำนวณจำนวนหน้าทั้งหมด
        $totalPages = ceil($total / $limit);

        // ส่งกลับข้อมูลทั้งหมดไปยัง View
        return [
            'logs' => $logs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRecords' => $total,
            'search' => $search,
            'action' => $action
        ];
    }

    // ฟังก์ชันสำหรับเรียกดู Log_Auth
    public function getPaginatedAuthLogs($page = 1, $search = null, $action = null, $status = null)
    {
        $limit = 20; // จำนวนรายการต่อหน้า
        $offset = ($page - 1) * $limit;

        // ดึงรายการ log พร้อมตัวกรอง
        $logs = $this->logModel->getPaginatedAuthLogs($limit, $offset, $search, $action, $status);

        // นับจำนวน log ทั้งหมด (ใช้กรองเหมือนกัน)
        $total = $this->logModel->countAuthLogs($search, $action, $status);

        // ✅ ดึงจำนวนทั้งหมด (ไม่จำกัดหน้า)
        $totalLogs = $this->logModel->countAuthLogs($search, $action, $status);

        // คำนวณจำนวนหน้าทั้งหมด
        $totalPages = ceil($total / $limit);

        // ส่งกลับข้อมูลทั้งหมดไปยัง View
        return [
            'logs' => $logs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRecords' => $total,
            'total' => $totalLogs,
            'search' => $search,
            'action' => $action,
            'status' => $status
        ];
    }
}
