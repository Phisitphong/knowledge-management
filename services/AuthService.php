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

    public function Login(string $username, string $password): ?array
    {
        // if (empty($username) || empty($password)) {
        //     $this->logService->logAuthAction([
        //         'action' => 'login_attempt',
        //         'username' => $username,
        //         'status' => 'FAILED',
        //         'message' => 'Username or password is empty',
        //     ]);
        //     return null;
        // } else {
        //     $this->logService->logAuthAction([
        //         'action' => 'LOGIN_FAILED',
        //         'username' => $username,
        //         'status' => 'FAIL',
        //         'message' => 'Attempting to log in',
        //     ]);
        // }

        $user = $this->authModel->getUser($username, $password);

        if ($user) {
            $this->logService->logAuthAction([
                'user_id' => $user['user_id'],
                'action' => 'login_success',
                'status' => 'SUCCESS',
                'message' => 'User logged in successfully',
            ]);
            return $user;
        } else {
            $this->logService->logAuthAction([
                'user_id' => $user['user_id'] ?? null,
                'action' => 'login_failed',
                'status' => 'FAILED',
                'message' => 'Incorrect username or password',
            ]);
            return null;
        }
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
                'message' => 'User logged out',
            ]);
            session_unset();
            session_destroy();
            header('Location: /login');
            exit;
        }
    }
}
