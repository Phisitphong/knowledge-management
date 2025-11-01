<?php

class UserService
{
    private UserModel $userModel;
    private LogService $logService;

    public function __construct(UserModel $userModel, LogService $logService)
    {
        $this->userModel = $userModel;
        $this->logService = $logService;
    }

    public function createUserAndLog(array $data)
    {
        $user_id = $this->userModel->createUser($data);

        if (!$user_id)
            return false;

        // พยายาม log แต่ไม่บล็อก process ถ้า log พัง
        try {
            $this->logService->logUserAction([
                'user_id' => $user_id,
                'action_by' => $data['action_by'] ?? 0, // default ถ้าไม่มี
                'action' => 'CREATE',
                'old_data' => null,
                'new_data' => $data,
                'message' => 'User created successfully',
            ]);
        } catch (Exception $e) {
            error_log("Log error: " . $e->getMessage());
        }

        return true;
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหาและหมวดหมู่
    public function getPaginatedUser($page = 1, $search = null, $type = null, $status = null)
    {
        $page = (int) $page;
        if ($page < 1)
            $page = 1;

        $limit = 2;
        $offset = ($page - 1) * $limit;

        // ✅ แปลงค่า type (จาก URL → DB)
        $typeMapping = [
            'full' => 1, // บัญชีเต็มรูปแบบ
            'limit' => 2, // บัญชีจำกัดสิทธิ์
        ];
        $role = $typeMapping[$type] ?? null; // ถ้าไม่มี match จะเป็น null

        // ✅ แปลงค่า status (จาก URL → DB)
        $statusMapping = [
            'available' => 1,
            'suspended' => 2,
        ];
        $statusValue = $statusMapping[$status] ?? null;

        $users = $this->userModel->getPaginatedUsers($limit, $offset, $search, $role);
        $total = $this->userModel->countUsers();
        $totalPages = ceil($total / $limit);

        return [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRecords' => $total,
        ];
    }

    public function updateUserAndLog(int $id, array $data): bool
    {
        $oldData = $this->userModel->getUserById($id);
        if (!$oldData) {
            return false;
        }

        // อัปเดตข้อมูลผู้ใช้
        $this->userModel->updateUser($id, $data);

        // ตรวจหาค่าที่มีการเปลี่ยนแปลง
        $changed = [];
        foreach ($data as $key => $newValue) {
            if (!isset($oldData[$key])) {
                continue;
            }

            if ($key === 'password') {
                if (!empty($newValue)) {
                    $changed[$key] = true; // ไม่ต้อง log ค่า
                }
                continue;
            }

            if (strval($newValue) !== strval($oldData[$key])) {
                $changed[$key] = [
                    'old' => $oldData[$key],
                    'new' => $newValue,
                ];
            }
        }

        // หากมีการเปลี่ยนแปลง จึงบันทึก log
        if (!empty($changed)) {
            $this->logService->logUserAction([
                'user_id' => $id,
                'action_by' => $data['action_by'] ?? ($_SESSION['admin_fullname'] ?? 'system'),
                'action' => 'UPDATE',
                'old_data' => array_intersect_key($oldData, $changed),
                'new_data' => array_intersect_key($data, $changed),
                'message' => 'อัพเดตข้อมูลผู้ดูแลสำเร็จ',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ]);
        }

        return true;
    }


    public function deleteUserAndLog(int $id, $action_by): bool
    {
        $oldData = $this->userModel->getUserById($id);
        if (!$oldData)
            return false;

        $this->userModel->deleteUser($id);

        return $this->logService->logUserAction([
            'user_id' => $id,
            'action_by' => $action_by,
            'action' => 'DELETE',
            'old_data' => $oldData,
            'new_data' => null,
            'message' => 'ลบบัญชีผู้ดูแลระบบ'
        ]);
    }

    public function getAllUsers(): array
    {
        return $this->userModel->getAllUsers();
    }

    public function getUserById(int $userId): ?array
    {
        return $this->userModel->getUserById($userId);
    }

    public function getAdminById(int $adminId): ?array
    {
        return $this->userModel->getAdminById($adminId);
    }
}
