<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/helpers/BreadcrumbHelper.php';

class BreadcrumbService
{
    private $authService;

    public function __construct($authService)
    {
        $this->authService = $authService;
    }

    public function getBreadcrumbData(array $customMap = []): array
    {
        $breadcrumbPaths = getBreadcrumbPaths($customMap);
        $isAdmin = $this->authService->isAdmin();

        return [
            'isAdmin' => $isAdmin,
            'breadcrumbMain' => $isAdmin ? 'แดชบอร์ดผู้ดูแลระบบ' : 'หน้าหลัก',
            'currentTitle' => $isAdmin ? 'แดชบอร์ด' : 'หน้าหลัก',
            'breadcrumbPaths' => $breadcrumbPaths
        ];
    }
}
