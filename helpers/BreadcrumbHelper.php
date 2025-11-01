<?php
function getBreadcrumbPaths(array $customMap = []): array
{
    $defaultMap = [
        // FOR USER 
        '/sarabun' => 'ประเภทสารบรรณ',
        '/education' => 'ประเภทงานศึกษา',
        '/printing' => 'ประเภทงานพิมพ์',
    

        // FOR ADMIN DASHBOARD
        '/manage-books' => 'รายการผู้ดูแลระบบ',
        '/manage-books/add' => 'เพิ่มรายการ',
        '/manage-books/details' => 'รายละเอียดหนังสือ',
        '/manage-users' => 'รายการสมาชิก',
        '/manage-users/add' => 'เพิ่มสมาชิก',
        '/logs-books' => 'ประวัติการจัดการหนังสือ',
        '/logs-users' => 'ประวัติการจัดการสมาชิก',
        '/logs-auth' => 'ประวัติการเข้าสู่ระบบ',
    ];

    $breadcrumbs = array_merge($defaultMap, $customMap);

    $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $parts = explode('/', trim($currentUrl, '/'));
    $path = '';
    $breadcrumbPaths = [];

    foreach ($parts as $part) {
        $path .= '/' . $part;
        if (isset($breadcrumbs[$path])) {
            $breadcrumbPaths[$path] = $breadcrumbs[$path];
        }
    }

    return $breadcrumbPaths;
}
