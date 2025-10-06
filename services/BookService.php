<?php
// File: services/BookService.php

class BookService
{
    private BookModel $bookModel;
    private LogService $logService;

    public function __construct($bookModel, $logService)
    {
        $this->bookModel = $bookModel;
        $this->logService = $logService;
    }

    public function getAllBooks()
    {
        return $this->bookModel->getBooks();
    }

    public function getBookById($id)
    {
        return is_numeric($id) ? $this->bookModel->getBookById($id) : null;
    }

    // ฟังก์ชันดึงข้อมูลหนังสือจากการค้นหาและหมวดหมู่
    public function getPaginatedBooks($page = 1, $search = null, $category = null, $department = null, $fiscal_year = null)
    {
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $books = $this->bookModel->getPaginatedBooks($limit, $offset, $search, $category, $department, $fiscal_year);
        
        $total = $this->bookModel->countBooks($search, $category, $department, $fiscal_year);
        $totalPages = ceil($total / $limit);

        return [
            'books' => $books,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRecords' => $total,
            'search' => $search,
            'category' => $category,
            'department' => $department,
            'fiscal_year' => $fiscal_year,
        ];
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
        return match (true) {
            $category && $search => $this->bookModel->getBooksBySearchNCategories($category, $search),
            $category => $this->bookModel->getBooksByCategory($category),
            $search => $this->bookModel->getBooksBySearch($search),
            default => $this->bookModel->getBooks()
        };
    }

    public function createBook($data, $files)
    {
        if (!$this->isValid($data, $files)) {
            return ['success' => false, 'message' => 'ข้อมูลผิดพลาด'];
        }

        try {
            $bookId = $this->bookModel->createBook($data, $files);
            $newData = $this->bookModel->getBookById($bookId);

            $this->logService->logBookAction([
                'book_id' => $bookId,
                'action' => 'CREATE',
                'old_data' => null,
                'new_data' => $newData,
                'action_by' => $data['action_by'] ?? null,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ]);

            return ['success' => true, 'message' => 'เพิ่มข้อมูลสำเร็จ'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()];
        }
    }

    public function updateBook($id, $data, $files)
    {
        try {
            $oldData = $this->bookModel->getBookById($id);
            if (!$oldData) {
                return false;
            }

            $this->bookModel->updateBook($id, $data, $files);

            // ตรวจหาค่าที่มีการเปลี่ยนแปลง
            $changed = [];
            foreach ($data as $key => $newValue) {
                if (!isset($oldData[$key])) {
                    continue;
                }

                if ($key === 'password') {
                    if (!empty($newValue)) {
                        $changed[$key] = true; // ไม่ต้อง log ค่า
                    }
                    continue;
                }

                if (strval($newValue) !== strval($oldData[$key])) {
                    $changed[$key] = [
                        'old' => $oldData[$key],
                        'new' => $newValue,
                    ];
                }
            }

            if (!empty($changed)) {
                $this->logService->logBookAction([
                    'book_id' => $id,
                    'action' => 'UPDATE',
                    'old_data' => array_intersect_key($oldData, $changed),
                    'new_data' => array_intersect_key($data, $changed),
                    'action_by' => $data['action_by'] ?? null,
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                ]);
            }

            return ['success' => true, 'message' => 'อัปเดตข้อมูลสำเร็จ'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()];
        }
    }

    public function deleteBook($id)
    {
        if (!is_numeric($id)) {
            return ['success' => false, 'message' => 'รหัสหนังสือไม่ถูกต้อง'];
        }

        try {
            $oldData = $this->bookModel->getBookById($id);
            $result = $this->bookModel->deleteBook($id);

            if ($result) {
                $this->logService->logBookAction([
                    'book_id' => $id,
                    'action' => 'DELETE',
                    'old_data' => $oldData,
                    'new_data' => null,
                    'action_by' => $_SESSION['action_by'] ?? 'system',
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                ]);
                return ['success' => true, 'message' => 'ลบข้อมูลสำเร็จ'];
            }

            return ['success' => false, 'message' => 'ไม่สามารถลบข้อมูลได้'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()];
        }
    }

    private function isValid($data, $files)
    {
        return isset(
            $data['book_name'],
            $data['fiscal_year'],
            $data['pages'],
            $data['category'],
            $data['department'],
            $files['book_img']['name'],
            $files['pdf']['name']
        ) && !empty($data['book_name']) && !empty($files['pdf']['name']);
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
}
