<?php
// File: services/BookService.php

class BookService
{
    private BookModel $bookModel;
    private LogService $logservice;

    public function __construct($bookModel, $logservice)
    {
        $this->bookModel = $bookModel;
        $this->logservice = $logservice;
    }

    public function getAllBooks()
    {
        return $this->bookModel->getBooks();
    }

    public function getBookById($id)
    {
        return is_numeric($id) ? $this->bookModel->getBookById($id) : null;
    }

    public function getBooksBySearch($search)
    {
        return $this->bookModel->getBooksBySearch($search);
    }

    public function getBooksByCategory($category)
    {
        return $this->bookModel->getBooksByCategory($category);
    }

    public function getBooksBySearchNCategories($category = null, $search = null)
    {
        if ($category && $search)
            return $this->bookModel->getBooksBySearchNCategories($category, $search);
        if ($category)
            return $this->bookModel->getBooksByCategory($category);
        if ($search)
            return $this->bookModel->getBooksBySearch($search);
        return $this->bookModel->getBooks();
    }

    public function createBook($data, $files)
    {
        if (!$this->isValid($data, $files)) {
            $_SESSION['errorAlert'] = "ข้อมูลผิดพลาด.";
            header('Location: /manage-books');
            exit();
        }

        $book_id = $this->bookModel->createBook($data, $files);
        $book_data = $this->bookModel->getBookById($book_id);
        $this->logservice->logBookAction([
            'book_id' => $book_id,
            'action' => 'CREATE',
            'old_data' => null,
            'new_data' => $book_data,
        ]);

        $_SESSION['successAlert'] = "เพิ่มข้อมูลสำเร็จ.";
        header('Location: /manage-books');
        exit();
    }

    public function updateBook($id, $data, $files)
    {
        $oldData = $this->bookModel->getBookById($id);
        $result = $this->bookModel->updateBook($id, $data, $files);
        $newData = $this->bookModel->getBookById($id);

        if ($result) {
            $this->logservice->logBookAction([
                'book_id' => $id,
                'action' => 'UPDATE',
                'old_data' => $oldData,
                'new_data' => $newData,
            ]);
        }
        return $result;
    }

    public function deleteBook($id)
    {
        if (!is_numeric($id)) {
            $_SESSION['error'] = "ไม่พบข้อมูล";
        } elseif ($this->bookModel->deleteBook($id)) {
            $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบ";
        }

        header('Location: /dashboard/manage');
        exit();
    }

    public function addCount($bookID)
    {
        return $this->bookModel->updateStats($bookID);
    }

    public function addDownload($file_id)
    {
        return $this->bookModel->updateDownloads($file_id);
    }

    public function downloadPDF($file_id)
    {
        $file_path = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/" . $file_id;

        if (!file_exists($file_path)) {
            echo "ไม่พบไฟล์: " . $file_path;
            exit;
        }

        $this->addDownload($file_id);

        header("Content-Type: application/pdf");
        header("Content-Disposition: attachment; filename=\"" . basename($file_id) . "\"");
        header("X-Content-Type-Options: nosniff");
        header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
        header("Connection: close");

        readfile($file_path);
        exit;
    }

    private function isValid($data, $files)
    {
        $requiredFields = ['book_name', 'fiscal_year', 'pages', 'category', 'department'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field]))
                return false;
        }

        return !empty($files['book_img']) && !empty($files['pdf']);
    }
}
