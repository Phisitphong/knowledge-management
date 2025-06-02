<?php
require_once './models/BookModel.php';
require_once './controllers/LogsController.php'; // เพิ่มการนำเข้า LogsController

class BookController
{
    private $model;
    private $logController;

    public function __construct($db)
    {
        $this->model = new Book($db);
        $this->logController = new LogsController($db); // สร้างอินสแตนซ์ของ LogsController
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
        $book = $this->model->getBooks(); // ใช้ getBooks() จาก Model
        return $book; // ใช้ getBooks() จาก Model
    }

    // ฟังก์ชันดึงข้อมูลหนังสือตาม ID
    public function getBookById($id)
    {
        if (is_numeric($id)) {
            return $this->model->getBookById($id);
        }
        return null; // หาก ID ไม่ถูกต้อง
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหา
    public function getBooksBySearch($search)
    {
        return $this->model->getBooksBySearch($search);
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากหมวดหมู่
    public function getBooksByCategory($category)
    {
        return $this->model->getBooksByCategory($category);
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหาและหมวดหมู่
    public function getBooksBySearchNCategories($category = null, $search = null)
    {
        if ($category && $search) {
            return $this->model->getBooksBySearchNCategories($category, $search);
        } elseif ($category) {
            return $this->model->getBooksByCategory($category);
        } elseif ($search) {
            return $this->model->getBooksBySearch($search);
        } else {
            return $this->model->getBooks();
        }
    }


    // ฟังก์ชันเพิ่มหนังสือใหม่
    public function createBook($dataBook, $files)
    {
        if ($this->validateData($dataBook, $files)) {

            $book_id = $this->model->createBook($dataBook, $files);

            // ดึงข้อมูลเก่าก่อนการอัปเดต
            $book_log = $this->model->getBookById($book_id);


            // บันทึกการเพิ่มข้อมูลลง BOOK LOG
            $this->logController->logBookAction($book_id, 'create', null, $book_log); // บันทึกการแก้ไขข้อมูลลง BOOK LOG
            $_SESSION['successAlert'] = "เพิ่มข้อมูลสำเร็จ.";
            header('Location: /manage-books');
            exit();
        }
        // ตั้งค่า session error และเปลี่ยนเส้นทางเมื่อข้อมูลไม่ถูกต้อง
        $_SESSION['errorAlert'] = "ข้อมูลผิดพลาด.";
        header('Location: /manage-books');
        exit();
    }

    // ฟังก์ชันแก้ไขข้อมูลหนังสือ
    public function updateBook($book_id, $DataBook, $files)
    {
        try {
            if ($this->validateUpdateData($DataBook, $files)) {

                // ดึงข้อมูลเก่าก่อนการอัปเดต
                $book_log = $this->model->getBookById($book_id);

                $this->model->updateBook($book_id, $DataBook, $files);

                // บันทึกการแก้ไขข้อมูลลง BOOK LOG
                $this->logController->logBookAction($book_id, 'update', $book_log, $DataBook); // บันทึกการแก้ไขข้อมูลลง BOOK LOG

                $_SESSION['successAlert'] = "แก้ไขข้อมูลสำเร็จ.";
                header('Location: /manage-books');
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['errorAlert'] = "เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . $e->getMessage();
            header('Location: /manage-books');
            exit();
        }
    }



    // ฟังก์ชันลบข้อมูลหนังสือ
    public function deleteBook($id)
    {
        if (is_numeric($id)) {
            if ($this->model->deleteBook($id)) {
                $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
            } else {
                $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบ";
            }
        } else {
            $_SESSION['error'] = "ไม่พบข้อมูล";
        }

        header('Location: /dashboard/manage');
        exit();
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
            $files['book_img'],
            $files['pdf']
        ) &&
            !empty($dataBook['book_name']) &&
            !empty($dataBook['fiscal_year']) &&
            !empty($dataBook['pages']) &&
            !empty($dataBook['category']) &&
            !empty($dataBook['department']) &&
            !empty($files['book_img']) &&
            !empty($files['pdf']);
    }


    // ฟังก์ชันตรวจสอบข้อมูลก่อนแก้ไข
    private function validateUpdateData($dataBook, $files)
    {
        return isset(
            $dataBook['book_name'],
            $dataBook['fiscal_year'],
            $dataBook['pages'],
            $dataBook['category'],
            $dataBook['department'],
            $files['book_img'],
            $files['pdf']

        ) &&
            !empty($dataBook['book_name']) &&
            !empty($dataBook['fiscal_year']) &&
            !empty($dataBook['pages']) &&
            !empty($dataBook['category']) &&
            !empty($dataBook['department']) &&
            !empty($files['book_img']) &&
            !empty($files['pdf']);
    }

    // ฟังก์ชันเพิ่มจำนวนผู้เข้าชม
    public function addCount($bookID)
    {
        return $this->model->updateStats($bookID);
    }

    // ฟังก์ชันเพิ่มจำนวนยอดการดาวน์โหลด
    public function addDownload($file_id)
    {
        return $this->model->updateDownloads($file_id);
    }

    public function downloadPDF($file_id)
    {
        // แปลง $file_id เป็นชื่อไฟล์จริงจาก Database (ถ้ามี)
        $file_name = $file_id; // ชื่อไฟล์ที่ถูกต้อง

        // แก้ไขเส้นทางให้ถูกต้อง
        $base_dir = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/";

        // กำหนดเส้นทางไฟล์
        $file_path = $base_dir . $file_name;

        // ตรวจสอบว่าไฟล์มีอยู่จริงหรือไม่
        if (!file_exists($file_path)) {
            echo "ไม่พบไฟล์: " . $file_path;  // พิมพ์เส้นทางที่ตรวจสอบเพื่อดูว่าเส้นทางถูกต้อง
            exit;
        }

        // เพิ่มจำนวนดาวน์โหลด
        $this->addDownload($file_id);

        // อ่านไฟล์และแสดงให้ผู้ใช้
        header("Content-Type: application/pdf");
        header("Content-Disposition: attachment; filename=\"" . basename($file_name) . "\"");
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
