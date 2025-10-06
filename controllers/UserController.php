<?php
require_once './core/Flash.php';
class UserController
{
    private $userService;
    private $logService;

    public function __construct(UserService $userService, LogService $logService)
    {
        $this->userService = $userService;
        $this->logService = $logService;
    }

    // ดึงข้อมูลผู้ใช้และ log ทั้งหมด
    public function getAllLogsByUserId(int $userId): array
    {
        return $userData = $this->userService->getUserById($userId);
        // $userData = $this->userService->getUserById($userId);
        // if (!$userData) return [];

        // // ดึง log ทั้ง 3 แบบ
        // $authLogs = $this->logService->getAuthLogsByUserId($userId);
        // $bookLogs = $this->logService->getBookLogsByUserId($userId);
        // $userLogs = $this->logService->getUserLogsByUserId($userId);

        // return [
        //     'users' => $userData,
        //     // 'auth_logs' => $authLogs,
        //     // 'book_logs' => $bookLogs,
        //     // 'user_logs' => $userLogs,
        // ];
        
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหาและหมวดหมู่
    public function getPaginatedUser($page = 1, $search = null, $category = null)
    {
        $page = (int) $page;
        if ($page < 1)
            $page = 1;

        return $this->userService->getPaginatedUser($page, $search, $category);
    }


    public function createUser($data)
    {
        if (!$this->validateData($data)) {
            Flash::set('error', 'ข้อมูลไม่ครบถ้วน');
            header('Location: /manage-users/add');
            exit;
        }

        $success = $this->userService->createUserAndLog($data);

        if ($success) {
            Flash::set('success', 'บันทึกข้อมูลสำเร็จ');
        } else {
            Flash::set('error', 'ไม่สามารถสร้างผู้ใช้ได้');
        }

        header('Location: /manage-users/add');
        exit;
    }

    public function updateUser($id, $data)
    {
        if (!$this->validateData($data)) {
            Flash::set('error', 'ข้อมูลไม่ครบถ้วน');
            header("Location: /manage-users/edit/$id");
            exit;
        }

        $success = $this->userService->updateUserAndLog($id, $data);

        Flash::set($success ? 'success' : 'error', $success ? 'บันทึกข้อมูลแล้ว' : 'บันทึกไม่สำเร็จ');
        header("Location: /manage-users/edit/$id");
        exit;
    }

    public function deleteUser($user_id, $action_by)
    {
        $success = $this->userService->deleteUserAndLog($user_id, $action_by);
        Flash::set($success ? 'success' : 'error', $success ? 'ลบข้อมูลสำเร็จ' : 'ลบไม่สำเร็จ');
        header("Location: /manage-users");
        exit;
    }

    public function getAllUsers()
    {
        return $this->userService->getAllUsers();
    }

    public function getUserById($id)
    {
        return $this->userService->getUserById((int) $id);
    }

    public function getAdminById($adminId)
    {
        return $this->userService->getAdminById((int) $adminId);
    }

    private function validateData($data)
    {
        return isset($data['username'], $data['title'], $data['firstname'], $data['lastname']) &&
            !empty($data['username']) && !empty($data['title']) &&
            !empty($data['firstname']) && !empty($data['lastname']);
    }
}
