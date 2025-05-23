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

    if (!empty($_POST['id'])) {
        // อัปเดตข้อมูล
        $bookId = $_POST['id'];
        $controller->updateBook($bookId, $dataBook, $files);
    } else {
        // เพิ่มข้อมูลใหม่
        $controller->createBook($dataBook, $files);
    }
}

if (isset($id)) {
    // ดึงข้อมูลมาแสดงในฟอร์มสำหรับแก้ไข
    $bookId = $id;

    var_dump($bookId);

    $bookData = $controller->getBookById($bookId);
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
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data" class="form">
        <?php if (isset($bookData)): ?>
            <input type="hidden" name="id" value="<?php echo $bookData['id']; ?>">
        <?php endif; ?>
        <div class="form__body">
            <!-- UPLOAD AREA -->
            <div class="upload__area">
                <!-- IMAGE UPLOAD -->
                <div class="upload__image">
                    <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
                        <?php if (!empty($bookData['img'])): ?>
                            <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>"
                                id="bookThumbnail" class="preview-img" style="display: block;">
                        <?php else: ?>
                            <i class="fa-solid fa-file-pdf pdf-icon" id="bookPdfIcon"></i>
                            <img id="bookThumbnail" class="preview-img" style="display: none;">
                            <p class="upload-text" id="bookFileName">อัปโหลดไฟล์รูปภาพหนังสือ</p>
                            <p class="upload-note" id="uploadNote">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png" hidden onchange="previewBookThumbnail(event)">
                    <button class="btn-remove" id="removeBookImgBtn" style="display: none;" onclick="removeBookThumbnail(event)">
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
                    <textarea class="input__name" id="book_name" name="book_name" rows="2" placeholder="กรอกชื่อหนังสือ" required><?php echo isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?></textarea>
                </div>
                <div class="form__group__column">
                    <div class="form__group">
                        <label for="pages" class="bold">จำนวนหน้า</label>
                        <input type="number" id="pages" name="pages" value="<?php echo isset($bookData['pages']) ? htmlspecialchars($bookData['pages']) : ''; ?>" required placeholder="กรอกจำนวนหน้า" min="1">
                    </div>
                    <div class="form__group">
                        <label for="fiscal_year" class="bold">ปีงบประมาณ</label>
                        <input type="text" id="fiscal_year" name="fiscal_year" value="<?php echo isset($bookData['fiscal_year']) ? htmlspecialchars($bookData['fiscal_year']) : ''; ?>" required placeholder="กรอกปีงบประมาณ">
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
                            <option value="โรงเรียนสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'โรงเรียนสารบรรณ') ? 'selected' : '' ?>>โรงเรียนสารบรรณ</option>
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
                    <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden onchange="updatePdfFileName(event)">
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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 32px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 16px;
        }

        .form {
            padding: 0;
        }

        .form-section {
            padding: 32px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #3b82f6;
        }

        /* Upload Area Styles */
        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .upload-card {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            background: #f8fafc;
        }

        .upload-card:hover {
            border-color: #3b82f6;
            background: #f1f5f9;
        }

        .upload-card.has-file {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .upload-icon {
            font-size: 48px;
            color: #94a3b8;
            margin-bottom: 16px;
        }

        .upload-card.has-file .upload-icon {
            color: #10b981;
        }

        .upload-text {
            font-weight: 500;
            color: #475569;
            margin-bottom: 8px;
        }

        .upload-note {
            font-size: 14px;
            color: #64748b;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            margin-bottom: 16px;
            display: none;
        }

        .btn-upload {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-top: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-upload:hover {
            background: #2563eb;
        }

        .btn-remove {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .btn-remove:hover {
            background: #dc2626;
        }

        /* Form Input Styles */
        .form-grid {
            display: grid;
            gap: 24px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-select {
            cursor: pointer;
        }

        /* Button Styles */
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            padding: 32px;
            background: #f8fafc;
        }

        .btn {
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 16px;
            min-width: 120px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
        }

        /* PDF Preview Styles */
        .pdf-preview {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .pdf-icon {
            font-size: 32px;
            color: #ef4444;
        }

        .file-info {
            flex: 1;
        }

        .file-name {
            font-weight: 500;
            color: #374151;
        }

        .file-size {
            font-size: 14px;
            color: #6b7280;
        }

        /* Responsive Design */
        @media (max-width: 768px) {

            .upload-grid,
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-section {
                padding: 24px;
            }

            .form-header {
                padding: 24px;
            }

            .form-actions {
                flex-direction: column;
                align-items: center;
            }
        }

        /* Animation */
        .upload-card,
        .form-input,
        .form-select,
        .form-textarea {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    </head>

    <body>
        <div class="container">
            <div class="form-header">
                <h1>จัดการข้อมูลหนังสือ</h1>
                <p>เพิ่มหรือแก้ไขข้อมูลหนังสือในระบบ</p>
            </div>

            <form class="form" method="POST" enctype="multipart/form-data">
                <!-- Book Image & PDF Upload Section -->
                <div class="form-section">
                    <h2 class="section-title">
                        <i class="fas fa-cloud-upload-alt"></i>
                        อัพโหลดไฟล์
                    </h2>
                    <div class="upload-grid">
                        <!-- Image Upload -->
                        <div class="upload-card" id="imageUploadCard" onclick="triggerImageInput()">
                            <div class="upload-icon">
                                <i class="fas fa-image"></i>
                            </div>
                            <img id="imagePreview" class="preview-image" alt="Preview">
                            <div class="upload-text">อัพโหลดรูปภาพหนังสือ</div>
                            <div class="upload-note">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</div>
                            <input type="file" id="imageInput" name="book_img" accept="image/jpeg,image/png" hidden onchange="previewImage(event)">
                            <button type="button" class="btn-remove" id="removeImageBtn" onclick="removeImage(event)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <!-- PDF Upload -->
                        <div class="upload-card" id="pdfUploadCard">
                            <div class="upload-icon">
                                <i class="fas fa-file-pdf pdf-icon"></i>
                            </div>
                            <div class="upload-text">อัพโหลดไฟล์ PDF</div>
                            <div class="upload-note">รองรับไฟล์ PDF ขนาดไม่เกิน 10MB</div>
                            <label for="pdfInput" class="btn-upload">เลือกไฟล์ PDF</label>
                            <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden onchange="previewPdf(event)">
                            <button type="button" class="btn-remove" id="removePdfBtn" onclick="removePdf(event)">
                                <i class="fas fa-times"></i>
                            </button>
                            <div id="pdfPreview" class="pdf-preview" style="display: none;">
                                <i class="fas fa-file-pdf pdf-icon"></i>
                                <div class="file-info">
                                    <div class="file-name" id="pdfFileName"></div>
                                    <div class="file-size" id="pdfFileSize"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Book Information Section -->
                <div class="form-section">
                    <h2 class="section-title">
                        <i class="fas fa-book"></i>
                        ข้อมูลหนังสือ
                    </h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="book_name" class="form-label">ชื่อหนังสือ</label>
                            <textarea id="book_name" name="book_name" class="form-textarea" rows="2" placeholder="กรอกชื่อหนังสือ" required></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pages" class="form-label">จำนวนหน้า</label>
                                <input type="number" id="pages" name="pages" class="form-input" placeholder="กรอกจำนวนหน้า" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="fiscal_year" class="form-label">ปีงบประมาณ</label>
                                <input type="text" id="fiscal_year" name="fiscal_year" class="form-input" placeholder="เช่น 2567" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category" class="form-label">หมวดหมู่ของหนังสือ</label>
                                <select id="category" name="category" class="form-select" required>
                                    <option value="" disabled selected>--- เลือกหมวดหมู่ ---</option>
                                    <option value="สารบรรณ">สารบรรณ</option>
                                    <option value="งานพิมพ์">งานพิมพ์</option>
                                    <option value="งานศึกษา">งานศึกษา</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="department" class="form-label">สังกัด</label>
                                <select id="department" name="department" class="form-select" required>
                                    <option value="" disabled selected>--- เลือกสังกัด ---</option>
                                    <option value="กองสารบรรณ">กองสารบรรณ</option>
                                    <option value="โรงเรียนสารบรรณ">โรงเรียนสารบรรณ</option>
                                    <option value="กองโรงพิมพ์">กองโรงพิมพ์</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="javascript:history.back()" class="btn btn-secondary">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>

        <script>
            // Image preview functionality
            function triggerImageInput() {
                document.getElementById('imageInput').click();
            }

            function previewImage(event) {
                const file = event.target.files[0];
                const card = document.getElementById('imageUploadCard');
                const preview = document.getElementById('imagePreview');
                const removeBtn = document.getElementById('removeImageBtn');

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        card.classList.add('has-file');
                        removeBtn.style.display = 'flex';

                        // Hide upload text and icon
                        const uploadIcon = card.querySelector('.upload-icon');
                        const uploadText = card.querySelector('.upload-text');
                        const uploadNote = card.querySelector('.upload-note');

                        uploadIcon.style.display = 'none';
                        uploadText.style.display = 'none';
                        uploadNote.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            }

            function removeImage(event) {
                event.stopPropagation();

                const card = document.getElementById('imageUploadCard');
                const preview = document.getElementById('imagePreview');
                const removeBtn = document.getElementById('removeImageBtn');
                const input = document.getElementById('imageInput');

                preview.style.display = 'none';
                preview.src = '';
                card.classList.remove('has-file');
                removeBtn.style.display = 'none';
                input.value = '';

                // Show upload text and icon
                const uploadIcon = card.querySelector('.upload-icon');
                const uploadText = card.querySelector('.upload-text');
                const uploadNote = card.querySelector('.upload-note');

                uploadIcon.style.display = 'block';
                uploadText.style.display = 'block';
                uploadNote.style.display = 'block';
            }

            // PDF preview functionality
            function previewPdf(event) {
                const file = event.target.files[0];
                const card = document.getElementById('pdfUploadCard');
                const preview = document.getElementById('pdfPreview');
                const removeBtn = document.getElementById('removePdfBtn');
                const fileName = document.getElementById('pdfFileName');
                const fileSize = document.getElementById('pdfFileSize');

                if (file) {
                    fileName.textContent = file.name;
                    fileSize.textContent = formatFileSize(file.size);

                    preview.style.display = 'flex';
                    card.classList.add('has-file');
                    removeBtn.style.display = 'flex';

                    // Hide upload elements
                    const uploadIcon = card.querySelector('.upload-icon');
                    const uploadText = card.querySelector('.upload-text');
                    const uploadNote = card.querySelector('.upload-note');
                    const uploadBtn = card.querySelector('.btn-upload');

                    uploadIcon.style.display = 'none';
                    uploadText.style.display = 'none';
                    uploadNote.style.display = 'none';
                    uploadBtn.style.display = 'none';
                }
            }

            function removePdf(event) {
                event.stopPropagation();

                const card = document.getElementById('pdfUploadCard');
                const preview = document.getElementById('pdfPreview');
                const removeBtn = document.getElementById('removePdfBtn');
                const input = document.getElementById('pdfInput');

                preview.style.display = 'none';
                card.classList.remove('has-file');
                removeBtn.style.display = 'none';
                input.value = '';

                // Show upload elements
                const uploadIcon = card.querySelector('.upload-icon');
                const uploadText = card.querySelector('.upload-text');
                const uploadNote = card.querySelector('.upload-note');
                const uploadBtn = card.querySelector('.btn-upload');

                uploadIcon.style.display = 'block';
                uploadText.style.display = 'block';
                uploadNote.style.display = 'block';
                uploadBtn.style.display = 'inline-block';
            }

            // Helper function to format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Form validation
            document.querySelector('.form').addEventListener('submit', function(e) {
                const requiredFields = document.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.style.borderColor = '#ef4444';
                        isValid = false;
                    } else {
                        field.style.borderColor = '#d1d5db';
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    alert('กรุณากรอกข้อมูลให้ครบถ้วน');
                }
            });
        </script>

        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
            <?php if (isset($bookData)): ?>
                <input type="hidden" name="id" value="<?php echo $bookData['id']; ?>">
            <?php endif; ?>

            <div class="form__body">
                <!-- Image Upload -->
                <div class="upload__area">
                    <div class="upload__image">
                        <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
                            <?php if (!empty($bookData['img'])): ?>
                                <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>" id="bookThumbnail" class="preview-img">
                            <?php else: ?>
                                <i class="fa-solid fa-image pdf-icon"></i>
                                <p class="upload-text">อัปโหลดภาพปกหนังสือ</p>
                                <p class="upload-note">รองรับ JPG, PNG ไม่เกิน 2MB</p>
                            <?php endif; ?>
                        </div>
                        <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png" hidden onchange="previewBookThumbnail(event)">
                        <button class="btn-remove" id="removeBookImgBtn" onclick="removeBookThumbnail(event)" style="display: none;"><i class="fas fa-x"></i></button>
                    </div>
                </div>

                <!-- Book Details -->
                <div class="form__input__area">
                    <div class="form__group">
                        <label for="book_name" class="bold">ชื่อหนังสือ</label>
                        <textarea id="book_name" name="book_name" rows="2" required placeholder="กรอกชื่อหนังสือ"><?php echo isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?></textarea>
                    </div>

                    <div class="form__group__column">
                        <div class="form__group">
                            <label for="pages" class="bold">จำนวนหน้า</label>
                            <input type="number" id="pages" name="pages" value="<?php echo isset($bookData['pages']) ? htmlspecialchars($bookData['pages']) : ''; ?>" required placeholder="กรอกจำนวนหน้า" min="1">
                        </div>
                        <div class="form__group">
                            <label for="fiscal_year" class="bold">ปีงบประมาณ</label>
                            <input type="text" id="fiscal_year" name="fiscal_year" value="<?php echo isset($bookData['fiscal_year']) ? htmlspecialchars($bookData['fiscal_year']) : ''; ?>" required placeholder="กรอกปีงบประมาณ">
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
                                <option value="" disabled selected>--- เลือกสังกัด ---</option>
                                <option value="กองสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'กองสารบรรณ') ? 'selected' : '' ?>>กองสารบรรณ</option>
                                <option value="โรงเรียนสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'โรงเรียนสารบรรณ') ? 'selected' : '' ?>>โรงเรียนสารบรรณ</option>
                                <option value="กองโรงพิมพ์" <?= (isset($bookData) && $bookData['department'] == 'กองโรงพิมพ์') ? 'selected' : '' ?>>กองโรงพิมพ์</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- PDF Upload -->
                <div class="upload__area">
                    <div class="upload__pdf">
                        <div class="pdf__preview">
                            <i class="fa-solid fa-file-pdf pdf-icon"></i>
                        </div>
                        <span class="file-name" id="pdfFileName">
                            <?php echo isset($bookData['pdfFile']) ? htmlspecialchars($bookData['pdfFile']) : 'อัพโหลดไฟล์ PDF'; ?>
                        </span>
                        <label for="pdfInput" class="btn-upload">เพิ่มไฟล์ PDF</label>
                        <button class="btn-remove" id="removePdfBtn" onclick="removePdf(event)" style="display: none;"><i class="fas fa-x"></i></button>
                        <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden onchange="updatePdfFileName(event)">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="form__input__area">
                    <div class="form__buttons">
                        <a href="javascript:history.back()" class="btn-secondary"><span class="bold">ยกเลิก</span></a>
                        <button type="submit" class="btn-primary"><span class="bold">บันทึก</span></button>
                    </div>
                </div>
            </div>
        </form> -->

        


        <!-- <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 2rem;
        }

        form {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 2rem;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .form__body {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .upload__area {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .upload__image,
        .upload__pdf {
            flex: 1;
        }

        .preview__image {
            border: 2px dashed #ccc;
            border-radius: 6px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            position: relative;
        }

        .preview__image:hover {
            border-color: #007bff;
        }

        .preview-img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: auto;
        }

        .pdf-icon {
            font-size: 3rem;
            color: #dc3545;
        }

        .upload-text {
            margin-top: 0.5rem;
            font-size: 0.95rem;
            color: #555;
        }

        .upload-note {
            font-size: 0.85rem;
            color: #888;
        }

        .form__input__area {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form__group {
            display: flex;
            flex-direction: column;
        }

        .form__group__column {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        label.bold {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            background: #fff;
            transition: border-color 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
        }

        textarea {
            resize: vertical;
        }

        .btn-upload,
        .btn-remove,
        .btn-primary,
        .btn-secondary {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            margin-top: 0.5rem;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
            border: none;
        }

        .btn-secondary {
            background-color: #f1f1f1;
            color: #333;
            border: 1px solid #ccc;
        }

        .btn-remove {
            background: transparent;
            border: none;
            color: #dc3545;
            font-size: 1.2rem;
            margin-left: 0.5rem;
        }

        .form__buttons {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .file-name {
            display: block;
            margin: 0.5rem 0;
            font-size: 0.95rem;
            color: #444;
        }

        @media (max-width: 600px) {
            .form__buttons {
                flex-direction: column;
            }
        }
    </style>
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
        <?php if (isset($bookData)): ?>
            <input type="hidden" name="id" value="<?php echo $bookData['id']; ?>">
        <?php endif; ?>

        <div class="form__body">
            <!-- Image Upload -->
        <div class="upload__area">
            <div class="upload__image">
                <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
                    <?php if (!empty($bookData['img'])): ?>
                        <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>" id="bookThumbnail" class="preview-img">
                    <?php else: ?>
                        <i class="fa-solid fa-image pdf-icon"></i>
                        <p class="upload-text">อัปโหลดภาพปกหนังสือ</p>
                        <p class="upload-note">รองรับ JPG, PNG ไม่เกิน 2MB</p>
                    <?php endif; ?>
                </div>
                <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png" hidden onchange="previewBookThumbnail(event)">
                <button class="btn-remove" id="removeBookImgBtn" onclick="removeBookThumbnail(event)" style="display: none;"><i class="fas fa-x"></i></button>
            </div>
        </div>

        <!-- Book Details -->
        <div class="form__input__area">
            <div class="form__group">
                <label for="book_name" class="bold">ชื่อหนังสือ</label>
                <textarea id="book_name" name="book_name" rows="2" required placeholder="กรอกชื่อหนังสือ"><?php echo isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?></textarea>
            </div>

            <div class="form__group__column">
                <div class="form__group">
                    <label for="pages" class="bold">จำนวนหน้า</label>
                    <input type="number" id="pages" name="pages" value="<?php echo isset($bookData['pages']) ? htmlspecialchars($bookData['pages']) : ''; ?>" required placeholder="กรอกจำนวนหน้า" min="1">
                </div>
                <div class="form__group">
                    <label for="fiscal_year" class="bold">ปีงบประมาณ</label>
                    <input type="text" id="fiscal_year" name="fiscal_year" value="<?php echo isset($bookData['fiscal_year']) ? htmlspecialchars($bookData['fiscal_year']) : ''; ?>" required placeholder="กรอกปีงบประมาณ">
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
                        <option value="" disabled selected>--- เลือกสังกัด ---</option>
                        <option value="กองสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'กองสารบรรณ') ? 'selected' : '' ?>>กองสารบรรณ</option>
                        <option value="โรงเรียนสารบรรณ" <?= (isset($bookData) && $bookData['department'] == 'โรงเรียนสารบรรณ') ? 'selected' : '' ?>>โรงเรียนสารบรรณ</option>
                        <option value="กองโรงพิมพ์" <?= (isset($bookData) && $bookData['department'] == 'กองโรงพิมพ์') ? 'selected' : '' ?>>กองโรงพิมพ์</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- PDF Upload -->
        <div class="upload__area">
            <div class="upload__pdf">
                <div class="pdf__preview">
                    <i class="fa-solid fa-file-pdf pdf-icon"></i>
                </div>
                <span class="file-name" id="pdfFileName">
                    <?php echo isset($bookData['pdfFile']) ? htmlspecialchars($bookData['pdfFile']) : 'อัพโหลดไฟล์ PDF'; ?>
                </span>
                <label for="pdfInput" class="btn-upload">เพิ่มไฟล์ PDF</label>
                <button class="btn-remove" id="removePdfBtn" onclick="removePdf(event)" style="display: none;"><i class="fas fa-x"></i></button>
                <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden onchange="updatePdfFileName(event)">
            </div>
        </div>

        <!-- Buttons -->
        <div class="form__input__area">
            <div class="form__buttons">
                <a href="javascript:history.back()" class="btn-secondary"><span class="bold">ยกเลิก</span></a>
                <button type="submit" class="btn-primary"><span class="bold">บันทึก</span></button>
            </div>
        </div>
        </div>
        </form> -->
</section>

<!-- <script>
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
            reader.onload = function(e) {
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
    document.addEventListener("DOMContentLoaded", function() {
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
        window.previewBookThumbnail = function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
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
        window.removeBookThumbnail = function(event) {
            event.preventDefault();
            bookThumbnail.src = defaultImage; // กลับไปใช้รูปเดิมจากฐานข้อมูล
            input.value = ''; // รีเซ็ตไฟล์ input
            removeBtn.style.display = 'none'; // ซ่อนปุ่มลบ
        };
    });
</script> -->