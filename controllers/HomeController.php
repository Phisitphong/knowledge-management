<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/helpers/view.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

class HomeController
{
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

    public function index()
    {
        // ตรวจสอบสิทธิ์
        if (isset($_SESSION['adminLogin'])) {
            $admin = $_SESSION['adminLogin'];
            $adminData = $this->userService->getAdminById($admin);
            if ($adminData['urole'] === '1') {
                $_SESSION['error'] = 'คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้!';
                header('Location: ' . BASE_URL . '/dashboard');
                exit;
            }
        }

        // breadcrumb
        $breadcrumbData = $this->breadcrumbService->getBreadcrumbData();

        // ประเภทหนังสือตาม URL
        $category = null;
        $uri = $_SERVER['REQUEST_URI'];
        if (strpos($uri, '/sarabun') !== false) {
            $category = 'สารบรรณ';
        } elseif (strpos($uri, '/education') !== false) {
            $category = 'งานศึกษา';
        } elseif (strpos($uri, '/printing') !== false) {
            $category = 'งานพิมพ์';
        }

        // ค้นหา
        $search = ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) ? $_GET['search'] : null;

        // ดึงหนังสือ
        $books = $this->bookService->getBooksBySearchNCategories($category, $search);

        // ส่งข้อมูลไป view
        loadView('main', 'home/-home', [
            'books' => $books,
            'category' => $category,
            'search' => $search,
            'pageTitle' => 'คลังความรู้ กรมสารบรรณทหารเรือ',
            'breadcrumbData' => $breadcrumbData
        ]);
    }

    public function viewBook($id)
    {
        $book = $this->bookService->getBookById($id);

        // if (!$book) {
        //     // ถ้าไม่เจอหนังสือก็ redirect กลับหน้าหลัก
        //     redirect('/dashboard');
        //     exit;
        // }

        // สร้าง breadcrumb data แบบง่าย
        $breadcrumbData = [
            'breadcrumbMain' => 'หน้าหลัก',
            'breadcrumbMainUrl' => BASE_URL . '/dashboard',
            'breadcrumbPaths' => [
                BASE_URL . '/category/' . urlencode($book['category']) => $book['category'],
            ],
            'currentTitle' => $book['book_name']
        ];

        loadView('main', 'home/view_book', [
            'book' => $book,
            'pageTitle' => 'ดูหนังสือ',
            'breadcrumbData' => $breadcrumbData
        ]);
    }


    // หน้าแชร์ไฟล์เว็บไซต์
    public function share()
    {
        loadView('main', 'home/_share_page', ['pageTitle' => 'แชร์ไฟล์']);
    }

    public function login()
    {

        if (isset($_SESSION['adminLogin'])) {
            // ผู้ใช้ล็อกอินแล้ว ไม่ควรเข้า login ซ้ำ
            header('Location: /dashboard');
            exit;
        }
        loadView('', 'Auth/sign_in', ['pageTitle' => 'เข้าสู่ระบบ']);
    }

    public function signout()
    {
        $database = new Database();
        $db = $database->conn;

        // สร้าง Model และ Service
        $authModel = new AuthModel($db);
        $logModel = new LogModel($db);
        $logService = new LogService($logModel);
        $authService = new AuthService($authModel, $logService);

        // สร้าง Controller
        $authController = new AuthController($authService);

        // เรียก logout
        $authController->logout();
    }
    public function viewPDF($file_id)
    {
        // decode URL (ถ้ามี %20 หรือ encoding อื่น ๆ)
        $file_name = urldecode($file_id);

        // แปลง encoding ให้เป็น UTF-8 แน่ใจ
        if (!mb_check_encoding($file_name, 'UTF-8')) {
            $file_name = mb_convert_encoding($file_name, 'UTF-8');
        }

        $base_dir = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/";
        $file_path = $base_dir . $file_name . '.pdf';

        if (!file_exists($file_path)) {
            echo "ไม่พบไฟล์: " . $file_path;
            exit;
        }

        $filename = $file_name . '.pdf';

        header("Content-Type: application/pdf");
        header('Content-Disposition: inline; filename="' . basename($filename) . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
        header("X-Content-Type-Options: nosniff");
        header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
        header("Connection: close");
        header("Accept-Ranges: none");

        readfile($file_path);
        exit;
    }
}