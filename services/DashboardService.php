<?php
class DashboardService
{
    private $model;

    private DashboardModel $dashboardModel;

    // ใช้ Dependency Injection รับ DashboardModel
    public function __construct(DashboardModel $dashboardModel)
    {
        $this->dashboardModel = $dashboardModel;
    }

    public function getDashboardStats()
    {
        return [
            'total_books' => $this->dashboardModel->getTotalBooks(),
            'total_views' => $this->dashboardModel->getTotalViews(),
            'total_downloads' => $this->dashboardModel->getTotalDownloads(),
            'total_admins' => $this->dashboardModel->getTotalAdmins()
        ];
    }
}