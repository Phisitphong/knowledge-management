<?php
session_start();
require_once('../../assets/config/database.php');

if (isset($_POST['submit'])) {
    // รับข้อมูลจากฟอร์ม
    $category = $_POST['category'];
    $book_name = $_POST['book_name'];
    $pages = $_POST['pages'];
    $fiscal_year = $_POST['fiscal_year'];
    $department = $_POST['department'];
    $published = $_POST['published'];

    // Upload Thumbnail
    $img = $_FILES['img'];
    $thumbnail_extension = pathinfo($img['name'], PATHINFO_EXTENSION);
    $thumbnail_path = '../../assets/uploads/thumbnail/' . uniqid() . '.' . $thumbnail_extension;

    // Upload PDF File
    $pdfFile = $_FILES['pdf'];
    $pdf_extension = pathinfo($pdfFile['name'], PATHINFO_EXTENSION);
    $pdf_path = '../../assets/uploads/pdf/' . uniqid() . '.' . $pdf_extension;

    // ตรวจสอบประเภทของไฟล์และบันทึกไฟล์
    $allow = array('jpg', 'jpeg', 'png', 'pdf');
    if (in_array($thumbnail_extension, $allow) && $pdf_extension == "pdf") {
        if ($img['size'] > 0 && $img['error'] == 0 && $pdfFile['size'] > 0 && $pdfFile['error'] == 0) {

            // ตรวจสอบว่ามีชื่อไฟล์ img หรือ pdf อยู่ในฐานข้อมูลหรือไม่
            $stmt = $conn->prepare("SELECT * FROM ebook WHERE img = :img OR pdfFile = :pdfFile");
            $stmt->bindParam(":img", $img['name']);
            $stmt->bindParam(":pdfFile", $pdfFile['name']);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $_SESSION['error'] = '<span id="B">ตรวจสอบชื่อไฟล์รูปภาพ หรือ ชื่อไฟล์ PDF ที่ซ้ำกับในระบบ</span>';
                // เรียกใช้ฟังก์ชัน convertToThaiDateTime2() เพื่อแปลงวันที่
                $_SESSION['error_details'] = '<table class="error">
                        <tr>
                            <td><span id="B">ชื่อหนังสือ</span></td>
                            <td>' . $row['book_name'] . '</td>
                        </tr>
                        <tr>
                            <td><span id="B">อัปโหลดเมื่อ</span></td>
                            <td>' . $row['uploaded'] . '</td>
                        </tr>
                    </table>';
                $_SESSION['error_details_more'] = "<span>** โปรดตรวจสอบชื่อไฟล์รูปภาพ หรือ ชื่อไฟล์ PDF ก่อน Upload **</span>";

                // กำหนดค่าของฟอร์มที่ต้องการให้โดยใช้ $_SESSION
                $_SESSION['form_values'] = array(
                    'book_name' => $_POST['book_name'],
                    'pages' => $_POST['pages'],
                    'category' => $_POST['category'],
                    'department' => $_POST['department'],
                    'fiscal_year' => $_POST['fiscal_year'],
                    'published' => $_POST['published'],
                );

                // ทำการ redirect ไปยังหน้าที่ต้องการ
                header("Location: ../addData.php");
                exit();
            }

            // อัปโหลดไฟล์
            if (move_uploaded_file($img['tmp_name'], $thumbnail_path) && move_uploaded_file($pdfFile['tmp_name'], $pdf_path)) {
                // เพิ่มข้อมูลลงในฐานข้อมูล
                $thumbnail_new_name = basename($thumbnail_path);
                $pdf_new_name = basename($pdf_path);
                date_default_timezone_set('Asia/Bangkok'); // ตั้งค่าโซนเวลาเป็น Asia/Bangkok
                $uploaded = date("Y-m-d H:i:s"); // ใส่วันที่และเวลาปัจจุบัน
                $sql = $conn->prepare("INSERT INTO ebook (img, category, book_name, pages, fiscal_year, department, published, uploaded, pdfFile) 
                    VALUES(:img, :category, :book_name, :pages, :fiscal_year, :department, :published, :uploaded, :pdfFile)");
                $sql->bindParam(":img", $thumbnail_new_name);
                $sql->bindParam(":category", $category);
                $sql->bindParam(":book_name", $book_name);
                $sql->bindParam(":pages", $pages);
                $sql->bindParam(":fiscal_year", $fiscal_year);
                $sql->bindParam(":department", $department);
                $sql->bindParam(":published", $published);
                $sql->bindParam(":uploaded", $uploaded);
                $sql->bindParam(":pdfFile", $pdf_new_name);
                $sql->execute();

                if ($sql) {
                    $_SESSION['success'] = "เพิ่มหนังสือสำเร็จ <a href='dashboard.php'><span id='B'>กลับหน้า Dashboard</span></a>";
                    header("location: ../addData.php");
                }
            } else {
                $_SESSION['error'] = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
                header("location: ../addData.php");
            }
        } else {
            $_SESSION['error'] = "กรุณาเลือกไฟล์ทั้งสอง (รูปภาพและ PDF)";
            header("location: ../addData.php");
        }
    } else {
        $_SESSION['error'] = "ประเภทของไฟล์ไม่ถูกต้อง (รูปภาพ: jpg, jpeg, png และ PDF)";
        header("location: ../addData.php");
    }
}

// ตรวจสอบว่า $sci_name ไม่มี [] หรือ ()
if (
    strpos($sci_name, '[') !== false || strpos($sci_name, ']') !== false || strpos($sci_name, '(') !== false || strpos($sci_name, ')') !== false
    || strpos($sci_name, ',') !== false
) {
    $_SESSION['errorUpload'] = "ห้ามใส่ [] () และ , ในชื่อวิทยาศาสตร์";
    header('location: ' . BASE_URL . '/management/addData');
    exit();
}
// ใส่ข้อมูลลงในตาราง logs_management
$log_Content = json_encode([
    'sci_name' => $sci_name,
    'serial_number' => $serial_number,
], JSON_UNESCAPED_UNICODE);
$sql = $conn->prepare("INSERT INTO logs_management (log_Name, log_Role, log_Status, log_Content) VALUES (:log_Name, :log_Role, :log_Status, :log_Content)");
$sql->bindParam(":log_Name", $log_Name);
$sql->bindParam(":log_Role", $log_Role);
$sql->bindParam(":log_Status", $log_Status);
$sql->bindParam(":log_Content", $log_Content);
$sql->execute();

// ยืนยันการทำธุรกรรม
$conn->commit();
