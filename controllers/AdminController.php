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

    public function dashboard()
    {
        $this->viewAdmin('admin/dashboard', ['pageTitle' => 'หน้าแรกผู้ดูแลระบบ']);
    }

    public function manageBooks()
    {
        $this->viewAdmin('ManageBook/manage_books', ['pageTitle' => 'จัดการหนังสือ']);
    }

    public function editBook($id)
    {
        $this->viewAdmin('ManageBook/Addpage', ['id' => $id, 'pageTitle' => 'แก้ไขหนังสือ']);
    }

    public function addBook()
    {
        $this->viewAdmin('ManageBook/Addpage', ['pageTitle' => 'เพิ่มหนังสือ']);
    }

    public function manageUsers()
    {
        $this->viewAdmin('ManageUser/manage_users', ['pageTitle' => 'จัดการผู้ใช้']);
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
        $this->viewAdmin('ManageUser/Form_User', [
            'id' => $id,
            'pageTitle' => 'แก้ไขผู้ใช้'
        ]);
    }

    public function viewUser($id)
    {
        // ไม่ต้องใช้ $_GET
        $this->viewAdmin('ManageUser/DetailsUser', ['id' => $id, 'pageTitle' => 'ข้อมูลผู้ใช้']);
    }

    public function addUser()
    {
        $this->viewAdmin('ManageUser/Form_User', ['pageTitle' => 'เพิ่มผู้ใช้']);
    }

    public function logsBooks()
    {
        $this->viewAdmin('logs/logs_books', ['pageTitle' => 'ประวัติการจัดการหนังสือภายในระบบ']);
    }

    public function logsUsers()
    {
        $this->viewAdmin('logs/logs', ['pageTitle' => 'ประวัติการจัดการบัญชีผู้ดูแล ภายในระบบ']);
    }

    public function logsUserDetails()
    {
        $id = $_GET['id'] ?? null;
        $this->viewAdmin('logs/logs', ['id' => $id, 'pageTitle' => 'รายละเอียดประวัติผู้ใช้']);
    }
}
