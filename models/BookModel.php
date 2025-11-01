<?php
class BookModel
{
    private $conn;
    private $table = 'books';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    // ดึงหนังสือทั้งหมด (สามารถกรองตามหมวดหมู่ได้)
    public function getBooks($category = null)
    {
        $query = "SELECT * FROM " . $this->table;
        if ($category) {
            $query .= " WHERE category = :category";
        }

        $stmt = $this->conn->prepare($query);
        if ($category) {
            $stmt->bindParam(':category', $category);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ดึงข้อมูลหนังสือตาม ID
    public function getBookById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE book_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ค้นหาหนังสือ
    public function getBooksBySearch($search)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE book_name LIKE :search";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':search', '%' . $search . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ดึงหนังสือตามหมวดหมู่
    public function getBooksByCategory($category)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE category = :category";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ค้นหาหนังสือจากการค้นหาและหมวดหมู่
    public function getBooksBySearchNCategories($category, $search)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE category = :category AND book_name LIKE :search";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->bindValue(':search', '%' . $search . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ฟังก์ชันดึงข้อมูลหนังสือแบบแบ่งหน้า
    public function getPaginatedBooksUser($limit, $offset, $search = null, $category = null)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        $params = [];

        if ($search) {
            $query .= " AND book_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($category) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }

        $query .= " ORDER BY published DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);

        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // นับจำนวนหนังสือทั้งหมด (ใช้กับการแบ่งหน้า)
    public function countBooksUser($search = null, $category = null)
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        $params = [];

        if ($search) {
            $query .= " AND book_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($category) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int) $result['total'] : 0;
    }

    // ฟังก์ชันดึงข้อมูลหนังสือแบบแบ่งหน้า
    public function getPaginatedBooks($limit, $offset, $search = null, $category = null, $department = null, $fiscal_year = null)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        $params = [];

        if ($search) {
            $query .= " AND book_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($category) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }
        if ($department) {
            $query .= " AND department = :department";
            $params[':department'] = $department;
        }
        if ($fiscal_year) {
            $query .= " AND fiscal_year = :fiscal_year";
            $params[':fiscal_year'] = $fiscal_year;
        }

        $query .= " ORDER BY published DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // นับจำนวนหนังสือทั้งหมด (ใช้กับการแบ่งหน้า)
    public function countBooks($search = null, $category = null, $department = null, $fiscal_year = null)
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        $params = [];

        if ($search) {
            $query .= " AND book_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($category) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }
        if ($department) {
            $query .= " AND department = :department";
            $params[':department'] = $department;
        }
        if ($fiscal_year) {
            $query .= " AND fiscal_year = :fiscal_year";
            $params[':fiscal_year'] = $fiscal_year;
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int) $result['total'] : 0;
    }

    // เพิ่มข้อมูล
    public function createBook($dataBook, $files)
    {
        $uploadPaths = $this->uploadFiles($files);
        if (!$uploadPaths) {
            return false;
        }

        return $this->insertBook($dataBook, $uploadPaths);
    }
    public function updateBook($BookID, $DataBook, $files)
    {
        $oldFiles = $this->getOldFiles($BookID);

        $uploadPaths = $this->uploadFiles($files);

        if ($uploadPaths === false) {
            return false; // อัปโหลดมี error จริง
        }

        // 🔥 เฉพาะไฟล์ที่อัปโหลดใหม่เท่านั้นที่ถูกลบ
        if (!empty($uploadPaths['book_img'])) {
            $this->deleteFile($_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/thumbnail/' . $oldFiles['img']);
        }

        if (!empty($uploadPaths['pdf'])) {
            $this->deleteFile($_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/pdf/' . $oldFiles['pdfFile']);
        }

        // ✅ รวมของเก่ากับของใหม่
        $finalFiles = [
            'book_img' => $uploadPaths['book_img'] ?? $oldFiles['img'],
            'pdf' => $uploadPaths['pdf'] ?? $oldFiles['pdfFile']
        ];

        return $this->editBook($BookID, $DataBook, $finalFiles);
    }



    public function editBook($id, $dataBook, $files)
    {
        $query = "UPDATE " . $this->table . " SET 
                  category = :category, 
                  book_name = :book_name, 
                  pages = :pages, 
                  fiscal_year = :fiscal_year, 
                  department = :department";

        // เพิ่มเฉพาะคอลัมน์ไฟล์ที่มีค่า
        if (!empty($files['book_img'])) {
            $query .= ", img = :img";
        }
        if (!empty($files['pdf'])) {
            $query .= ", pdfFile = :pdfFile";
        }

        $query .= " WHERE book_id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":category", $dataBook['category']);
        $stmt->bindValue(":book_name", $dataBook['book_name']);
        $stmt->bindValue(":pages", $dataBook['pages']);
        $stmt->bindValue(":fiscal_year", $dataBook['fiscal_year']);
        $stmt->bindValue(":department", $dataBook['department']);
        $stmt->bindValue(":id", $id);

        if (!empty($files['book_img'])) {
            $stmt->bindValue(":img", $files['book_img']);
        }
        if (!empty($files['pdf'])) {
            $stmt->bindValue(":pdfFile", $files['pdf']);
        }

        return $stmt->execute();
    }

    // ลบไฟล์เฉพาะที่มีอยู่จริง
    private function deleteFileIfExists($filePath)
    {
        if (!empty($filePath) && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // อัปโหลดไฟล์เดียว
    private function uploadFile($file, $targetDir)
    {
        $targetPath = $targetDir . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $targetPath;
        }
        return false;
    }


    // ดึงข้อมูลไฟล์เก่าจากฐานข้อมูล
    private function getOldFiles($id)
    {
        $stmt = $this->conn->prepare("SELECT img, pdfFile FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ลบไฟล์เก่า
    private function deleteOldFiles($img, $pdf)
    {
        $uploadDirImg = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/thumbnail/';
        $uploadDirPdf = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/pdf/';

        $imgPath = $uploadDirImg . $img;
        $pdfPath = $uploadDirPdf . $pdf;

        $this->deleteFile($imgPath);
        $this->deleteFile($pdfPath);
    }

    public function uploadFiles($files)
    {
        $result = [];

        $allowedImageExtensions = ['jpg', 'jpeg', 'png'];
        $allowedPdfExtension = 'pdf';

        $uploadDirImg = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/thumbnail/';
        $uploadDirPdf = $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/pdf/';

        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        // 📷 รูปภาพ
        if (!empty($files['book_img']['name'])) {
            $imgExt = strtolower(pathinfo($files['book_img']['name'], PATHINFO_EXTENSION));
            $imgMimeType = finfo_file($finfo, $files['book_img']['tmp_name']);
            $validImageMimeTypes = ['image/jpeg', 'image/png'];

            if (!in_array($imgExt, $allowedImageExtensions) || !in_array($imgMimeType, $validImageMimeTypes)) {
                $_SESSION['errorAlert'] = "ไฟล์รูปภาพต้องเป็น JPG หรือ PNG เท่านั้น";
                return false;
            }

            if ($files['book_img']['size'] > 5 * 1024 * 1024) {
                $_SESSION['errorAlert'] = "ขนาดไฟล์รูปภาพต้องไม่เกิน 5MB";
                return false;
            }

            if (!file_exists($uploadDirImg)) {
                mkdir($uploadDirImg, 0777, true);
            }

            $imgPath = $uploadDirImg . uniqid() . "." . $imgExt;
            if (!move_uploaded_file($files['book_img']['tmp_name'], $imgPath)) {
                $_SESSION['errorAlert'] = "เกิดข้อผิดพลาดในการอัปโหลดรูป";
                return false;
            }

            $result['book_img'] = basename($imgPath);
        }

        // 📄 PDF
        if (!empty($files['pdf']['name'])) {
            $pdfExt = strtolower(pathinfo($files['pdf']['name'], PATHINFO_EXTENSION));
            $pdfMimeType = finfo_file($finfo, $files['pdf']['tmp_name']);
            $validPdfMimeType = 'application/pdf';

            if ($pdfExt !== $allowedPdfExtension || $pdfMimeType !== $validPdfMimeType) {
                $_SESSION['errorAlert'] = "ไฟล์เอกสารต้องเป็น PDF เท่านั้น";
                return false;
            }

            if ($files['pdf']['size'] > 10 * 1024 * 1024) {
                $_SESSION['errorAlert'] = "ขนาดไฟล์ PDF ต้องไม่เกิน 10MB";
                return false;
            }

            if (!file_exists($uploadDirPdf)) {
                mkdir($uploadDirPdf, 0777, true);
            }

            $pdfPath = $uploadDirPdf . uniqid() . "." . $pdfExt;
            if (!move_uploaded_file($files['pdf']['tmp_name'], $pdfPath)) {
                $_SESSION['errorAlert'] = "เกิดข้อผิดพลาดในการอัปโหลด PDF";
                return false;
            }

            $result['pdf'] = basename($pdfPath);
        }

        finfo_close($finfo);

        // ✅ ไม่ได้อัปโหลดอะไรเลย ก็ return array เปล่า ไม่ใช่ false
        return $result;
    }

    public function insertBook($dataBook, $files)
    {
        // ฟังก์ชันหาค่า book_id ถัดไป
        $nextId = $this->getNextAvailableBookId();

        $query = "INSERT INTO " . $this->table . "
                (book_id, img, pdfFile, book_name, category, pages, fiscal_year, department, published, uploaded)
                VALUES (:book_id, :img, :pdfFile, :book_name, :category, :pages, :fiscal_year, :department, NOW(), NOW())";

        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(":book_id", $nextId); // ใช้เลข book_id ที่ระบบสร้าง
        $stmt->bindValue(":img", $files['book_img']);
        $stmt->bindValue(":pdfFile", $files['pdf']);
        $stmt->bindValue(":book_name", $dataBook['book_name']);
        $stmt->bindValue(":category", $dataBook['category']);
        $stmt->bindValue(":pages", $dataBook['pages']);
        $stmt->bindValue(":fiscal_year", $dataBook['fiscal_year']);
        $stmt->bindValue(":department", $dataBook['department']);

        if ($stmt->execute()) {
            return $nextId;
        }
        return false;
    }

    // ฟังก์ชันหาค่า book_id ถัดไปแบบไม่ข้ามเลข
    private function getNextAvailableBookId()
    {
        $startId = 10001;
        $stmt = $this->conn->query("SELECT book_id FROM " . $this->table . " ORDER BY book_id ASC");
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $nextId = $startId;
        foreach ($ids as $id) {
            if ((int) $id !== $nextId) {
                break;
            }
            $nextId++;
        }

        return $nextId;
    }

    // เพิ่มข้อมูลประวัติการเพิ่มหนังสือ
    public function insertLog($bookID, $action)
    {
        $query = "INSERT INTO logs (book_id, action, created_at) VALUES (:book_id, :action, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':book_id', $bookID, PDO::PARAM_INT);
        $stmt->bindParam(':action', $action);
        return $stmt->execute();
    }
    // ลบหนังสือ
    public function deleteBook($id)
    {
        try {
            // เริ่ม Transaction
            $this->conn->beginTransaction();

            // ค้นหาข้อมูลหนังสือ
            $stmt = $this->conn->prepare("SELECT img, pdfFile FROM " . $this->table . " WHERE book_id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                $this->conn->rollBack();
                return false; // ไม่มีข้อมูลให้ลบ
            }

            // กำหนดเส้นทางไฟล์แบบเต็ม
            $uploadDirImg = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/thumbnail/";
            $uploadDirPdf = $_SERVER['DOCUMENT_ROOT'] . "/assets/uploads/pdf/";

            $imgPath = $uploadDirImg . $result['img'];
            $pdfPath = $uploadDirPdf . $result['pdfFile'];

            // ลบไฟล์
            $imgDeleted = $this->deleteFile($imgPath);
            $pdfDeleted = $this->deleteFile($pdfPath);

            // หากไฟล์ถูกลบสำเร็จหรือไม่มีไฟล์อยู่แล้ว ดำเนินการลบข้อมูลจากฐานข้อมูล
            if ($imgDeleted && $pdfDeleted) {
                $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE book_id = :id");
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                if ($stmt->execute()) {
                    $this->conn->commit();
                    return true;
                }
            }

            // ถ้าเกิดข้อผิดพลาด
            $this->conn->rollBack();
            return false;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Error deleting book: " . $e->getMessage());
            return false;
        }
    }

    // ฟังก์ชันลบไฟล์
    private function deleteFile($filePath)
    {
        if (file_exists($filePath) && is_file($filePath)) {
            return unlink($filePath);
        }
        return true; // ถ้าไฟล์ไม่มีอยู่แล้ว ก็ถือว่าไม่มีข้อผิดพลาด
    }

    public function incrementViewsByFile($pdfFile, $book_id)
    {
        $stmt = $this->conn->prepare("UPDATE books SET views = views + 1 WHERE book_id = :book_id");
        $stmt->bindValue(':book_id', $book_id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // BookModel
    public function incrementDownloadsByFile($pdfFile, $book_id)
    {
        $stmt = $this->conn->prepare("UPDATE books SET downloads = downloads + 1 WHERE book_id = :book_id");
        $stmt->bindValue(':book_id', $book_id, PDO::PARAM_STR);
        $res = $stmt->execute();
        var_dump($res, $stmt->rowCount()); // ดูว่ามี row ถูกอัปเดตหรือไม่
        return $res;
    }
}