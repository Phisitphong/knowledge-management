<?php
function checkPermission(string $currentPath): void
{
    // ไม่มี session → กลับไป login
    if (empty($_SESSION['urole'])) {
        header('Location: /login');
        exit;
    }

    $role = (int) $_SESSION['urole'];

    // FullAdmin (1) เข้าทุกหน้าได้
    if ($role === 1) {
        return;
    }

    // HalfAdmin (2) → อนุญาตเฉพาะ path ที่กำหนด
    if ($role === 2) {
        $allowedPaths = [
            '/dashboard',
            '/manage-users',
            '/manage-users/add',
            '/manage-users/edit', // ใช้ startsWith
        ];

        $ok = false;
        foreach ($allowedPaths as $allowed) {
            if (str_starts_with($currentPath, $allowed)) {
                $ok = true;
                break;
            }
        }

        if (!$ok) {
            header('HTTP/1.1 403 Forbidden');
            // include __DIR__ . '/../views/errors/unauthorized.php'; // ทำหน้า unauthorized เอง
            exit;
        }
        return;
    }

    // role อื่น ๆ ไม่อนุญาต
    header('Location: /login');
    exit;
}
