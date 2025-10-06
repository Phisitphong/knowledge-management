<?php
class AuthService
{
    private AuthModel $authModel;
    private LogService $logService;

    public function __construct(AuthModel $authModel, LogService $logService)
    {
        $this->authModel = $authModel;
        $this->logService = $logService;
    }

    public function isAdmin(): bool
    {
        return isset($_SESSION['urole']) && $_SESSION['urole'] == 1;
    }

    public function login(string $username, string $password): array
    {
        // 1. ตรวจสอบช่องว่าง
        if (empty($username) || empty($password)) {
            $this->logService->logAuthAction([
                'user_id' => null,
                'action' => 'login_failed',
                'status' => 'FAILED',
                'message' => 'ข้อมูลไม่ครบถ้วน',
                'username' => $username,
                'error_type' => 'empty_fields'
            ]);
            return ['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน'];
        }

        // 2. ดึง user จาก DB
        $user = $this->authModel->getUserByUsername($username);
        if (!$user) {
            $this->logService->logAuthAction([
                'user_id' => null,
                'action' => 'login_failed',
                'status' => 'FAILED',
                'message' => 'ไม่พบชื่อผู้ใช้ในระบบ',
                'username' => $username,
                'error_type' => 'user_not_found'
            ]);
            return ['success' => false, 'message' => 'ไม่พบชื่อผู้ใช้ในระบบ'];
        }

        // 3. ตรวจสอบ password
        if (!password_verify($password, $user['password'])) {
            $this->logService->logAuthAction([
                'user_id' => $user['user_id'],
                'action' => 'login_failed',
                'status' => 'FAILED',
                'message' => 'รหัสผ่านไม่ถูกต้อง',
                'username' => $username,
                'error_type' => 'invalid_password'
            ]);
            return ['success' => false, 'message' => 'รหัสผ่านไม่ถูกต้อง'];
        }

        // 4. ตรวจสอบ status
        if ((int) $user['status'] !== 1) { // 1=active
            $this->logService->logAuthAction([
                'user_id' => $user['user_id'],
                'action' => 'login_failed',
                'status' => 'FAILED',
                'message' => 'บัญชีถูกระงับ',
                'username' => $username,
                'error_type' => 'account_suspended'
            ]);
            return ['success' => false, 'message' => 'บัญชีของคุณถูกระงับ'];
        }

        // // 5. ตรวจสอบ role
        // if ((int) $user['urole'] === 1) { // 1=admin, 2=user
        //     $this->logService->logAuthAction([
        //         'user_id' => $user['user_id'],
        //         'action' => 'login_failed',
        //         'status' => 'FAILED',
        //         'message' => 'ไม่มีสิทธิ์เข้าถึง',
        //         'username' => $username,
        //         'error_type' => 'insufficient_privileges'
        //     ]);
        //     return ['success' => false, 'message' => 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้'];
        // }

        // 6. สำเร็จ
        $this->logService->logAuthAction([
            'user_id' => $user['user_id'],
            'action' => 'login_success',
            'status' => 'SUCCESS',
            'message' => 'เข้าสู่ระบบสำเร็จ',
            'username' => $username
        ]);

        return [
            'success' => true,
            'user' => [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'urole' => (int) $user['urole'],
                'status' => (int) $user['status']
            ]
        ];
    }


    public function logout($userId)
    {
        if (!empty($_SESSION['adminLogin'])) {
            $userId = $_SESSION['adminLogin'];
            // บันทึก log logout
            $this->logService->logAuthAction([
                'user_id' => $userId,
                'action' => 'logout',
                'status' => 'SUCCESS',
                'message' => 'ออกจากระบบสำเร็จ',
            ]);
            session_unset();
            session_destroy();
            header('Location: /login');
            exit;
        }
    }
}
