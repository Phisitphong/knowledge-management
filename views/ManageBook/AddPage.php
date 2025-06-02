<?php

// require section
require_once './assets/config/config.php';
require_once './assets/config/database.php';
require_once './assets/includes/convertToThaiDateTime.php';
require_once './controllers/AuthController.php';
require_once './controllers/UserController.php';
require_once './controllers/BookController.php';

$database = new Database();
$db = $database->conn;

$message = '';
$userData = null; // ตัวแปรเก็บข้อมูลผู้ใช้ในกรณีแก้ไข

$controller = new BookController($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataBook = [
        'book_name' => $_POST['book_name'],
        'pages' => $_POST['pages'],
        'category' => $_POST['category'],
        'department' => $_POST['department'],
        'fiscal_year' => $_POST['fiscal_year'],
    ];

    $files = [
        'book_img' => $_FILES['book_img'] ?? null,
        'pdf' => $_FILES['pdf'] ?? null,
    ];

    if (!empty($_POST['book_id'])) {
        // อัปเดตข้อมูล
        $book_id = $_POST['book_id'];
        $controller->updateBook($book_id, $dataBook, $files);
    } else {
        // เพิ่มข้อมูลใหม่
        $controller->createBook($dataBook, $files);
    }
}

if (isset($id)) {

    $book_id = $id; // สมมติว่า $id มาจาก URL หรือการส่งค่าจากฟอร์ม

    var_dump($book_id);

    $bookData = $controller->getBookById($book_id);
}
?>

<!-- Alert -->
<?php require_once './core/Flash.php'; ?>

<!-- Alert -->
<?php if (Flash::has('success')): ?>
    <div class="popup-alert success">
        <i class="fa-regular fa-circle-check"></i>
        <span>เพิ่มข้อมูลสำเร็จ</span>
        <!-- <span><?= Flash::get('success') ?></span> -->
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>
<?php if (Flash::has('error')): ?>
    <div class="popup-alert error">
        <i class="fa-regular fa-circle-xmark"></i>
        <span><?= Flash::get('error') ?></span>
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
<?php endif; ?>

<!-- Content -->
<section class="addPage">
    <header class="manageUser-header">
        <?php $currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // สร้างลิสต์ที่แมป URL กับชื่อที่อยากแสดง
        $breadcrumbs = [
            '/manage-users' => 'รายการสมาชิก',
            '/manage-users/add' => 'เพิ่มสมาชิก',
            '/manage-books' => 'จัดการหนังสือภายในระบบ',
            '/manage-books/add' => 'เพิ่มหนังสือภายในระบบ',
            '/logs-users' => 'ประวัติการใช้งาน',
        ];

        // สร้างเส้นทาง breadcrumb
        $breadcrumbPaths = [];

        // แยก path ออกมาเป็นส่วน ๆ
        $parts = explode('/', trim($currentUrl, '/'));
        $path = '';
        foreach ($parts as $part) {
            $path .= '/' . $part;
            if (isset($breadcrumbs[$path])) {
                $breadcrumbPaths[$path] = $breadcrumbs[$path];
            }
        }
        ?>

        <div class="breadcumb">
            <a href="javascript:history.back()" class="breadcumb-arrow">
                <i class="fas fa-arrow-left"></i>
            </a>

            <a href="<?= BASE_URL; ?>/dashboard" class="breadcumb-separator">
                <i class="fas fa-home"></i> หน้าหลัก
            </a>

            <?php foreach ($breadcrumbPaths as $url => $title): ?>
                <span class="breadcumb-separator">/</span>
                <a href="<?= BASE_URL . $url; ?>" class="breadcumb-link">
                    <p class="bold"><?= htmlspecialchars($title); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </header>

    <!-- FORM  -->
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data"
        class="form">
        <?php if (isset($bookData)): ?>
            <input type="hidden" name="book_id" value="<?php echo $bookData['book_id']; ?>"
        <?php endif; ?>
        <div class="form__body">
            <!-- UPLOAD AREA -->
            <div class="upload__area">
                <!-- IMAGE UPLOAD -->
                <div class="upload__image">
                    <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
                        <?php if (!empty($bookData['img'])): ?>
                            <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>" id="bookThumbnail"
                                class="preview-img" style="display: block;">
                        <?php else: ?>
                            <i class="fa-solid fa-file-pdf pdf-icon" id="bookPdfIcon"></i>
                            <img id="bookThumbnail" class="preview-img" style="display: none;">
                            <p class="upload-text" id="bookFileName">อัปโหลดไฟล์รูปภาพหนังสือ</p>
                            <p class="upload-note" id="uploadNote">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png" hidden
                        onchange="previewBookThumbnail(event)">
                    <button class="btn-remove" id="removeBookImgBtn" style="display: none;"
                        onclick="removeBookThumbnail(event)">
                        <i class="fas fa-x"></i>
                    </button>
                </div>
                <!-- IMAGE UPLOAD END -->
            </div>

            <!-- Book Details -->
            <div class="form__input__area">
                <!-- <div class="form__group">
                    <label for="book_name" class="bold">ชื่อหนังสือ</label>
                    <input class="input__name" type="text" id="book_name" name="book_name" value="<?php echo isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?>" required placeholder="กรอกชื่อหนังสือ">
                </div> -->
                <div class="form__group">
                    <label for="book_name" class="bold">ชื่อหนังสือ</label>
                    <textarea class="input__name" id="book_name" name="book_name" rows="2" placeholder="กรอกชื่อหนังสือ"
                        required><?php echo isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?></textarea>
                </div>
                <div class="form__group__column">
                    <div class="form__group">
                        <label for="pages" class="bold">จำนวนหน้า</label>
                        <input type="number" id="pages" name="pages"
                            value="<?php echo isset($bookData['pages']) ? htmlspecialchars($bookData['pages']) : ''; ?>"
                            required placeholder="กรอกจำนวนหน้า" min="1">
                    </div>
                    <div class="form__group">
                        <label for="fiscal_year" class="bold">ปีงบประมาณ</label>
                        <input type="text" id="fiscal_year" name="fiscal_year"
                            value="<?php echo isset($bookData['fiscal_year']) ? htmlspecialchars($bookData['fiscal_year']) : ''; ?>"
                            required placeholder="กรอกปีงบประมาณ">
                    </div>
                </div>
                <div class="form__group__column">
                    <div class="form__group">
                        <label for="category" class="bold">หมวดหมู่ของหนังสือ</label>
                        <select id="category" name="category" required>
                            <option value="" disabled selected>--- เลือกหมวดหมู่ ---</option>
                            <option value="สารบรรณ" <?= (isset($bookData) && $bookData['category'] == 'สารบรรณ') ? 'selected' : '' ?>>สารบรรณ</option>
                            <option value="งานพิมพ์" <?= (isset($bookData) && $bookData['category'] == 'งานพิมพ์') ? 'selected' : '' ?>>งานพิมพ์</option>
                            <option value="งานศึกษา" <?= (isset($bookData) && $bookData['category'] == 'งานศึกษา') ? 'selected' : '' ?>>งานศึกษา</option>
                        </select>
                    </div>
                    <div class="form__group">
                        <label for="department" class="bold">สังกัด</label>
                        <select id="department" name="department" required>
                            <option value="" disabled selected>--- เลือกหมวดหมู่ ---</option>
                            <option value="กองสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'กองสารบรรณ') ? 'selected' : '' ?>>กองสารบรรณ</option>
                            <option value="โรงเรียนสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'โรงเรียนสารบรรณ') ? 'selected' : '' ?>>โรงเรียนสารบรรณ
                            </option>
                            <option value="กองโรงพิมพ์" <?= (isset($bookData) && $bookData['department'] == 'กองโรงพิมพ์') ? 'selected' : '' ?>>กองโรงพิมพ์</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- ส่วนของการการจัดการ -->
        <div class="form__body">
            <div class="upload__area">
                <!-- PDF Upload -->
                <div class="upload__pdf">
                    <div class="pdf__preview">
                        <i class="fa-solid fa-file-pdf pdf-icon"></i>
                    </div>
                    <span class="file-name" id="pdfFileName">
                        <?php echo isset($bookData['pdfFile']) ? htmlspecialchars($bookData['pdfFile']) : 'อัพโหลดไฟล์ PDF'; ?>
                    </span></span>
                    <label for="pdfInput" class="btn-upload">เพิ่มไฟล์ PDF</label>
                    <span class="btn-remove" id="removePdfBtn" style="display: none;" onclick="removePdf(event)">
                        <i class="fas fa-x"></i>
                    </span>
                    <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden
                        onchange="updatePdfFileName(event)">
                </div>
            </div>
            <div class="form__input__area">
                <div class="form__buttons">
                    <a href="javascript:history.back()" class="btn-secondary"><span class="bold">ยกเลิก</span></a>
                    <button type="submit" class="btn-primary"><span class="bold">บันทึก</span></button>
                </div>
            </div>
        </div>
    </form>

    <div class="container1" style="display: none;">
        <label for="pdf-upload">อัปโหลดไฟล์ PDF</label>
        <input type="file" id="pdf-upload" accept="application/pdf" required>

        <button type="submit">บันทึกข้อมูล</button>
        </form>

        <div id="pdf-preview">
            <p>Preview หน้าแรกของ PDF:</p>
            <canvas id="pdf-canvas"></canvas>
        </div>
    </div>

    <!-- PDF.js library -->
    <script type="module">
        import * as pdfjsLib from '/assets/javascript/pdf.mjs';

        // ต้องใช้ absolute หรือ relative path ที่ถูกต้อง
        pdfjsLib.GlobalWorkerOptions.workerSrc = '/assets/javascript/pdf.worker.mjs';

        // จากนี้คือ logic preview PDF เหมือนเดิม
        const fileInput = document.getElementById('pdf-upload');
        const canvas = document.getElementById('pdf-canvas');
        const ctx = canvas.getContext('2d');

        fileInput.addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file || file.type !== 'application/pdf') {
                alert('กรุณาเลือกไฟล์ PDF');
                return;
            }

            const fileReader = new FileReader();
            fileReader.onload = async function () {
                const typedarray = new Uint8Array(this.result);

                const pdf = await pdfjsLib.getDocument({ data: typedarray }).promise;
                const page = await pdf.getPage(1);
                const viewport = page.getViewport({ scale: 1.5 });

                canvas.width = viewport.width;
                canvas.height = viewport.height;

                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                await page.render(renderContext).promise;
            };
            fileReader.readAsArrayBuffer(file);
        });

        document.getElementById('book-form').addEventListener('submit', function (e) {
            e.preventDefault();
            alert('บันทึกข้อมูลเรียบร้อย (ตัวอย่าง)');
        });
    </script>
</section>

<script>
    function updatePdfFileName(event) {
        const input = event.target;
        const fileName = document.getElementById('pdfFileName');
        const removeBtn = document.getElementById('removePdfBtn');

        if (input.files.length > 0) {
            fileName.textContent = input.files[0].name; // แสดงชื่อไฟล์
            removeBtn.style.display = 'inline-block'; // แสดงปุ่มลบ
        } else {
            fileName.textContent = 'No file chosen';
            removeBtn.style.display = 'none';
        }
    }

    function removePdf(event) {
        event.preventDefault();

        const fileName = document.getElementById('pdfFileName');
        const input = document.getElementById('pdfInput');
        const removeBtn = document.getElementById('removePdfBtn');

        fileName.textContent = 'No file chosen';
        input.value = '';

        // ปิด required ชั่วคราว
        input.required = false;
        setTimeout(() => (input.required = true), 0);

        removeBtn.style.display = 'none';
    }
</script>

<script>
    function triggerBookImageInput() {
        document.getElementById('bookImgInput').click();
    }

    function previewBookThumbnail(event) {
        const input = event.target;
        const thumbnail = document.getElementById('bookThumbnail');
        const pdfIcon = document.getElementById('bookPdfIcon');
        const fileName = document.getElementById('bookFileName');
        const note = document.getElementById('uploadNote');
        const removeBtn = document.getElementById('removeBookImgBtn');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                thumbnail.src = e.target.result;
                thumbnail.style.display = 'block';
                pdfIcon.style.display = 'none';
                fileName.style.display = 'none';
                note.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
            removeBtn.style.display = 'block';
        }
    }

    function removeBookThumbnail(event) {
        event.preventDefault();
        const thumbnail = document.getElementById('bookThumbnail');
        const pdfIcon = document.getElementById('bookPdfIcon');
        const fileName = document.getElementById('bookFileName');
        const note = document.getElementById('uploadNote');
        const input = document.getElementById('bookImgInput');
        const removeBtn = document.getElementById('removeBookImgBtn');

        thumbnail.src = '';
        thumbnail.style.display = 'none';
        pdfIcon.style.display = 'block';
        fileName.style.display = 'block';
        note.style.display = 'block';
        fileName.textContent = 'อัปโหลดไฟล์รูปภาพหนังสือ';
        input.value = '';
        removeBtn.style.display = 'none';
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const bookThumbnail = document.getElementById('bookThumbnail');
        const fileName = document.getElementById('bookFileName');
        const removeBtn = document.getElementById('removeBookImgBtn');
        const input = document.getElementById('bookImgInput');
        const thumbnail = document.getElementById('bookThumbnail');
        const pdfIcon = document.getElementById('bookPdfIcon');
        const note = document.getElementById('uploadNote');

        // เก็บค่า URL ของรูปจากฐานข้อมูล
        const defaultImage = "<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>";

        // ฟังก์ชันแสดงรูปภาพใหม่ที่อัปโหลด
        window.previewBookThumbnail = function (event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    bookThumbnail.src = e.target.result;
                    thumbnail.style.display = 'block';
                    pdfIcon.style.display = 'none';
                    fileName.style.display = 'none';
                    note.style.display = 'none';
                };
                reader.readAsDataURL(file);

                fileName.textContent = file.name;
                removeBtn.style.display = 'block'; // แสดงปุ่มลบเมื่อมีการอัปโหลดใหม่
                thumbnail.style.display = 'block';
                pdfIcon.style.display = 'none';
                fileName.style.display = 'none';
                note.style.display = 'none';

            }
        };

        // ฟังก์ชันลบรูป (กลับไปใช้รูปจากฐานข้อมูล)
        window.removeBookThumbnail = function (event) {
            event.preventDefault();
            bookThumbnail.src = defaultImage; // กลับไปใช้รูปเดิมจากฐานข้อมูล
            input.value = ''; // รีเซ็ตไฟล์ input
            removeBtn.style.display = 'none'; // ซ่อนปุ่มลบ
        };
    });
</script>