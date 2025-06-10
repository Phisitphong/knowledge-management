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

    public function createUserAndLog(array $data): bool
    {
        $userId = $this->userModel->createUser($data);
        if (!$userId)
            return false;

        return $this->logService->logUserAction([
            'user_id' => $userId,
            'action_by' => $data['action_by'] ?? null,
            'action' => 'CREATE',
            'old' => null,
            'new' => $data,
            'message' => 'User created successfully'
        ]);
    }

    public function updateUserAndLog(int $id, array $data, $action_by): bool
    {
        $oldData = $this->userModel->getUserById($id);
        if (!$oldData)
            return false;

        $this->userModel->updateUser($id, $data);

        return $this->logService->logUserAction([
            'user_id' => $id,
            'action_by' => $action_by,
            'action' => 'UPDATE',
            'old' => $oldData,
            'new' => $data,
            'message' => 'User updated'
        ]);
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
            'old' => $oldData,
            'new' => null,
            'message' => 'User deleted'
        ]);
    }

    public function getAllUsers(): array
    {
        return $this->userModel->getAllUsers();
    }

    public function getUserById(int $id): ?array
    {
        return $this->userModel->getUserById($id);
    }

    public function getAdminById(int $adminId): ?array
    {
        return $this->userModel->getAdminById($adminId);
    }
}
