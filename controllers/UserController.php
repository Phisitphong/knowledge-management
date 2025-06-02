<?php
require_once './models/UserModel.php';
require_once './helpers/PasswordCrypto.php'; // เพิ่มการนำเข้า PasswordCrypto
require_once './controllers/LogsController.php'; // เพิ่มการนำเข้า LogsController
require_once './core/Flash.php';


class UserController
{
    private $model; // โมเดลสำหรับจัดการผู้ใช้
    private $logController; // เพิ่มตัวแปรสำหรับโมเดล LogsModel

    public function __construct($db)
    {
        $this->model = new UserModel($db); // สร้างอินสแตนซ์ของ UserModel
        $this->logController = new LogsController($db); // สร้างอินสแตนซ์ของ LogsController
    }

    // ฟังก์ชันสร้างผู้ใช้
    public function createUser($data)
    {
        if ($this->validateData($data)) {
            $newUserId = $this->model->createUser($data);
            if ($newUserId) {
                $this->logController->logAction($newUserId, 'CREATE', null, $data, 'SUCCESS', 'User created successfully');
                Flash::set('success', 'บันทึกข้อมูลสำเร็จ');
            } else {
                $this->logController->logAction(0, 'create', null, $data, 'FAIL', 'Failed to create user in DB');
                $_SESSION['errorAlert'] = "Failed to create user.";
            }
            header('Location: /manage-users/add');
            exit();
        }

        $this->logController->logAction(0, 'create', null, $data, 'FAIL', 'Invalid input data');
        $_SESSION['errorAlert'] = "Invalid input data.";
        header('Location: /manage-users/add');
        exit();
    }


    // ฟังก์ชันดึงข้อมูลทั้งหมด
    public function getAllUsers()
    {
        $users = $this->model->getAllUsers();
        return $users;
    }

    // ฟังก์ชันดึงข้อมูลเฉพาะ ID จาก USERID
    public function getUserById($id)
    {
        if (is_numeric($id)) {
            return $this->model->getUserById($id);
        }
        return null; // หาก ID ไม่ถูกต้อง
    }

    public function getAdminById($admin)
    {
        if (is_numeric($admin)) {
            return $this->model->getAdminById($admin);
        }
        return null; // หาก ID ไม่ถูกต้อง
    }

    // ฟังก์ชันแก้ไขข้อมูล
    // public function updateUser($dataID, $data)
    // {
    //     if ($this->validateData($data)) {
    //         // ดึงข้อมูลเก่าก่อนการอัปเดต
    //         $oldData = $this->model->getUserById($dataID);

    //         // อัพเดตข้อมูลผู้ใช้
    //         $this->model->updateUser($dataID, $data);

    //         // บันทึกประวัติการจัดการบัญชี
    //         $this->logController->logAction($dataID, 'update', $oldData, $data); // บันทึกการอัปเดตผู้ใช้

    //         // ตั้งค่า session success และเปลี่ยนเส้นทางเมื่อสำเร็จ
    //         Flash::set('success', 'บันทึกข้อมูล');
    //         // ตรวจสอบว่ามีการอัปเดตข้อมูลหรือไม่

    //         header('Location: /manage-users/edit/' . $dataID);
    //         exit();
    //     }
    //     // Redirect ในกรณีที่ validate ไม่ผ่านหรืออัปเดตไม่สำเร็จ
    //     header('Location: /manage-users');
    //     exit();
    // }


    // ฟังก์ชันลบข้อมูล
    public function deleteUser($id)
    {
        if (is_numeric($id)) {
            $result = $this->model->deleteUser($id);
            // $result = $this->model->saveUserLog($data);
            if ($result) {
                header('Location: /dashboard/manageuser');
            }
        }
        return false; // หาก ID ไม่ถูกต้อง
    }

    // ฟังก์ชันตรวจสอบการกรอกรหัสผ่าน
    public function validatePassword($inputPassword, $storedHash)
    {
        return password_verify($inputPassword, $storedHash);
    }

    // ฟังก์ชันตรวจสอบข้อมูลก่อนบันทึก
    private function validateData($data)
    {
        return isset(
            $data['username'],
            $data['title'],
            $data['firstname'],
            $data['lastname']
        ) &&
            !empty($data['username']) &&
            !empty($data['title']) &&
            !empty($data['firstname']) &&
            !empty($data['lastname']);
    }
}
