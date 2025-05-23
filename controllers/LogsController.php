<?php
require_once './models/LogsModel.php'; // เพิ่มการนำเข้าโมเดล LogModel

class LogsController
{

    private $logModel;

    public function __construct($db)
    {
        $this->logModel = new LogModel($db);
    }

    // ฟังก์ชันสำหรับบันทึก Log
    public function logAction($user_id, $action, $oldData, $data)
    {
        return $this->logModel->saveUserLog($user_id, $action, $oldData, $data);
    }

    // ฟังก์ชันสำหรับบันทึก Log ของการจัดการหนังสือ
    public function logBookAction($data, $action, $oldData)
    {

        if ($oldData != null) {
            return $this->logModel->saveBookLogUpdate($data, $action, $oldData);
        }
        return $this->logModel->saveBookLog($data, $action);
    }

    // ฟังก์์ชันเรีกยดู Log
    public function getLogs()
    {
        return $this->logModel->getUserLogs();
    }

    // ฟังก์ชันสำหรับเรียกดู Log ของผู้ใช้
    public function getUserLogs($user_id)
    {
        return $this->logModel->getUserLogsByID($user_id);
    }

    // ค้นหาข้อมูล LogUsers
    public function searchLogs($search)
    {
        return $this->logModel->searchLogs($search);
    }

    // ดึงข้อมูล Log ของการจัดการหนังสือทั้งหมด
    public function getAllBookLogs()
    {
        return $this->logModel->getAllBookLogs();
    }

    // Controller: ดึงข้อมูล log หนังสือตาม search และ action (ยืดหยุ่นมากขึ้น)
    public function getFilteredBookLogs(?string $search = null, ?string $action = null): array
    {
        // ถ้าไม่มี search และ action เลย ให้ดึงทั้งหมด
        if (empty($search) && empty($action)) {
            return $this->logModel->getAllBookLogs();
        }

        // ส่งค่าแบบตรงไปตรงมา ไม่ต้องแปลง null เป็น string
        return $this->logModel->getBooksLog_BySearchAndAction($search, $action);
    }
}
