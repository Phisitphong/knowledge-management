<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/core/Controller.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/helpers/view.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

class AdminController extends Controller
{

    // private function render($viewPath, $data = [])
    // {
    //     loadView('admin', $viewPath, $data);
    // }

    private $authService;
    private $userService;
    private $bookService;
    private $breadcrumbService;

    public function __construct(AuthService $auth_service, UserService $userService, BookService $bookService, BreadcrumbService $breadcrumbService)
    {
        $this->authService = $auth_service;
        $this->userService = $userService;
        $this->bookService = $bookService;
        $this->breadcrumbService = $breadcrumbService;
    }

    public function dashboard()
    {
        $this->viewAdmin('admin/dashboard', ['pageTitle' => 'หน้าแรกผู้ดูแลระบบ']);
    }

    public function manageBooks($page = 1)
    {
        $search = $_GET['s'] ?? null;
        $category = $_GET['category'] ?? null;
        $department = $_GET['department'] ?? null;
        $fiscal_year = $_GET['fiscal_year'] ?? null;

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageBook/manage_books', [
            'pageTitle' => 'จัดการหนังสือ',
            'page' => $page,
            'search' => $search,
            'category' => $category,
            'department' => $department,
            'fiscal_year' => $fiscal_year,
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function editBook($id)
    {
        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageBook/Addpage', [
            'id' => $id,
            'pageTitle' => 'แก้ไขหนังสือ',
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function viewBook($id)
    {

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        // ไม่ต้องใช้ $_GET
        $this->viewAdmin('ManageBook/_details_book', ['id' => $id, 'pageTitle' => 'ข้อมูลหนังสือ', 'breadcrumbData' => $breadcrumbData]);
    }

    public function addBook()
    {

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageBook/Addpage', ['pageTitle' => 'เพิ่มหนังสือ', 'breadcrumbData' => $breadcrumbData]);
    }

    public function manageUsers($page = 1)
    {
        $search = $_GET['s'] ?? null;

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageUser/manage_users', [
            'pageTitle' => 'จัดการผู้ดูแลระบบ',
            'page' => $page,
            'search' => $search,
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function addUser()
    {
        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageUser/Form_User', [
            'pageTitle' => 'เพิ่มบัญชีผู้ดูแลระบบ',
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    // public function editUser()
    // {
    //     $request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    //     $parts = explode('/', trim($request, '/'));
    //     $id = $parts[count($parts) - 1]; // สมมุติว่า id อยู่ท้ายสุด เช่น /edit/42367

    //     $this->viewAdmin('ManageUser/EditUser', ['id' => $id, 'pageTitle' => 'แก้ไขผู้ใช้']);
    // }

    public function editUser($id)
    {
        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageUser/Form_User', [
            'id' => $id,
            'pageTitle' => 'แก้ไขบัญชีผู้ดูแลระบบ',
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function viewUser($id)
    {
        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('ManageUser/DetailsUser', ['id' => $id, 'pageTitle' => 'ข้อมูลผู้ใช้', 'breadcrumbData' => $breadcrumbData]);
    }

    public function logsBooks($page = 1)
    {
        $search = $_GET['s'] ?? null;
        $action = $_GET['action'] ?? null;
        $status = $_GET['status'] ?? null;
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('logs/log_template', [
            'pageTitle' => 'ประวัติการจัดการหนังสือภายในระบบ',
            'page' => $page,
            'search' => $search,
            'action' => $action,
            'status' => $status,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function logsUsers($page = 1)
    {
        $search = $_GET['s'] ?? null;
        $action = $_GET['action'] ?? null;
        $status = $_GET['status'] ?? null;
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('logs/log_template', [
            'pageTitle' => 'ประวัติการจัดการผู้ใช้ภายในระบบ',
            'page' => $page,
            'search' => $search,
            'action' => $action,
            'status' => $status,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    // -- Log Auth --
    public function logsAuth($page = 1)
    {
        $search = $_GET['s'] ?? null;

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        $this->viewAdmin('logs/log_template', [
            'pageTitle' => 'ประวัติการเข้าสู่ระบบ',
            'page' => $page,
            'search' => $search,

            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function logsUserDetails()
    {
        $id = $_GET['id'] ?? null;
        $this->viewAdmin('logs/logs', ['id' => $id, 'pageTitle' => 'รายละเอียดประวัติผู้ใช้']);
    }
}
