<?php
require_once './core/Flash.php';
class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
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

        $success = $this->userService->updateUserAndLog($id, $data, $data['action_by']);

        Flash::set($success ? 'success' : 'error', $success ? 'บันทึกข้อมูลแล้ว' : 'บันทึกไม่สำเร็จ');
        header("Location: /manage-users/edit/$id");
        exit;
    }

    public function deleteUser($id, $action_by)
    {
        $success = $this->userService->deleteUserAndLog($id, $action_by);
        Flash::set($success ? 'success' : 'error', $success ? 'ลบข้อมูลสำเร็จ' : 'ลบไม่สำเร็จ');
        header("Location: /dashboard/manageuser");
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

    private function validateData($data): bool
    {
        return isset($data['username'], $data['title'], $data['firstname'], $data['lastname']) &&
            !empty($data['username']) && !empty($data['title']) &&
            !empty($data['firstname']) && !empty($data['lastname']);
    }
}
