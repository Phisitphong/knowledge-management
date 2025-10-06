<?php
class GuestMiddleware
{
    public function handle()
    {
        if (isset($_SESSION['adminLogin']) && !isset($_SESSION['login_success'])) {
            header('Location: /dashboard');
            exit;
        }
        return true;
    }
}
