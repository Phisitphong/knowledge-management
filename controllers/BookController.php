<?php
require_once './core/Flash.php';

class BookController
{

    private BookService $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    private function redirectWithFlash($url, $type, $message)
    {
        Flash::set($type, $message);
        header("Location: $url");
        exit;
    }

    public function handleAction($params)
    {
        $action = $params['action'];
        $id = $params['id'];
        echo "Book Action: $action, Book ID: $id";
    }
    // ฟังก์ชันดึงข้อมูลหนังสือทั้งหมด
    public function getAllBooks()
    {
        $book = $this->bookService->getAllBooks(); // ใช้ getBooks() จาก Model
        return $book; // ใช้ getBooks() จาก Model
    }

    // ฟังก์ชันดึงข้อมูลหนังสือตาม ID
    public function getBookById($id)
    {
        if (is_numeric($id)) {
            return $this->bookService->getBookById($id);
        }
        return null; // หาก ID ไม่ถูกต้อง
    }

    // ฟังก์ชันดึงข้อมูลหนังสือตาม ID
    // public function getBookById($id)
    // {
    //     if (is_numeric($id)) {
    //         return $this->bookService->getBookById($id);
    //     }
    //     return null; // หาก ID ไม่ถูกต้อง
    // }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหาและหมวดหมู่
    public function getPaginatedBooks($page = 1, $search = null, $category = null, $department = null, $fiscal_year = null)
    {
        return $this->bookService->getPaginatedBooks($page, $search, $category, $department, $fiscal_year);
    }

    public function createBook($dataBook, $files)
    {
        $result = $this->bookService->createBook($dataBook, $files);
        $type = $result['success'] ? 'success' : 'error';
        $this->redirectWithFlash('/manage-books/add', $type, $result['message']);
    }

    public function updateBook($book_id, $dataBook, $files)
    {
        $result = $this->bookService->updateBook($book_id, $dataBook, $files);
        $type = $result['success'] ? 'success' : 'error';
        $this->redirectWithFlash('/manage-books', $type, $result['message']);
    }

    public function deleteBook($id)
    {
        $result = $this->bookService->deleteBook($id);
        $type = $result['success'] ? 'success' : 'error';
        $this->redirectWithFlash('/manage-books', $type, $result['message']);
    }


    // ฟังก์ชันตรวจสอบข้อมูลก่อนเพิ่ม
    private function validateData($dataBook, $files)
    {
        return isset(
            $dataBook['book_name'],
            $dataBook['fiscal_year'],
            $dataBook['pages'],
            $dataBook['category'],
            $dataBook['department'],
            $files['book_img']['name'],
            $files['pdf']['name']
        ) &&
            !empty($dataBook['book_name']) &&
            !empty($dataBook['fiscal_year']) &&
            !empty($dataBook['pages']) &&
            !empty($dataBook['category']) &&
            !empty($dataBook['department']) &&
            !empty($files['book_img']['name']) &&
            !empty($files['pdf']['name']);
    }


    // // ฟังก์ชันเพิ่มจำนวนผู้เข้าชม
    // public function addCount($bookID)
    // {
    //     return $this->model->updateStats($bookID);
    // }

    // // ฟังก์ชันเพิ่มจำนวนยอดการดาวน์โหลด
    // public function addDownload($file_id)
    // {
    //     return $this->model->updateDownloads($file_id);
    // }

    // public function downloadPDF($file_id)
    // {
    //     // แปลง $file_id เป็นชื่อไฟล์จริงจาก Database (ถ้ามี)
    //     $file_name = $file_id; // ชื่อไฟล์ที่ถูกต้อง

    //     // แก้ไขเส้นทางให้ถูกต้อง
    //     $base_dir = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/";

    //     // กำหนดเส้นทางไฟล์
    //     $file_path = $base_dir . $file_name;

    //     // ตรวจสอบว่าไฟล์มีอยู่จริงหรือไม่
    //     if (!file_exists($file_path)) {
    //         echo "ไม่พบไฟล์: " . $file_path;  // พิมพ์เส้นทางที่ตรวจสอบเพื่อดูว่าเส้นทางถูกต้อง
    //         exit;
    //     }

    //     // เพิ่มจำนวนดาวน์โหลด
    //     $this->addDownload($file_id);

    //     // อ่านไฟล์และแสดงให้ผู้ใช้
    //     header("Content-Type: application/pdf");
    //     header("Content-Disposition: attachment; filename=\"" . basename($file_name) . "\"");
    //     header("X-Content-Type-Options: nosniff");
    //     header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");
    //     header("Connection: close");
    //     header("Accept-Ranges: none");

    //     readfile($file_path);
    //     exit;
    // }
}
