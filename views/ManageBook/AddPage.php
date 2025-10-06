<?php

$bookData = null;
if (!empty($id)) {
    $bookData = $bookController->getBookById($id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['book_id'] ?? null;

    $dataBook = [
        'book_name' => trim($_POST['book_name']),
        'pages' => $_POST['pages'],
        'category' => $_POST['category'],
        'department' => $_POST['department'],
        'fiscal_year' => $_POST['fiscal_year'],
        'status' => $_POST['status'],
        'action_by' => $adminData['title'] . $adminData['firstname'] . ' ' . $adminData['lastname']
    ];

    $files = [
        'book_img' => $_FILES['book_img'] ?? null,
        'pdf' => $_FILES['pdf'] ?? null,
    ];

    if ($id) {
        $bookController->updateBook($id, $dataBook, $files);
    } else {
        $bookController->createBook($dataBook, $files);
    }
}
?>

<!-- Alert -->
<?php if (Flash::has('success')): ?>
    <div class="popup-alert success">
        <i class="fa-regular fa-circle-check"></i>
        <span><?= Flash::get('success') ?></span>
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
    <?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/views/components/Breadcrumb.php';
    ?>
    <!-- FORM  -->
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data"
        class="form">
        <?php if (isset($bookData)): ?>
            <input type="hidden" name="book_id" value="<?php echo $bookData['book_id']; ?>">
        <?php endif; ?>
        <div class="form__body">
            <!-- Book Details -->
            <div class="form__input__area">
                <div class="form__group">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="bookTitle">ชื่อหนังสือ *</label>
                            <input type="text" id="bookTitle" name="book_name"
                                value="<?= isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?>"
                                required placeholder="กรอกชื่อหนังสือ">
                        </div>

                        <div class="form-group full-width">
                            <label for="bookDescription">คำอธิบาย</label>
                            <textarea id="bookDescription" name="bookDescription"
                                placeholder="กรอกคำอธิบายหนังสือ (ไม่บังคับ)"></textarea>
                        </div>
                    </div>
                </div>

                <div class=" form__group__column">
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
                <div class="form_sub03">
                    <div class="form__subheader">
                        <h4 class="bold">สถานะการใช้งาน</h4>
                        <p>กำหนดสถานะการใช้งานของผู้ดูแลระบบ</p>
                    </div>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="status" value="publish" <?= ($bookData['status'] ?? '') === 'publish' ? 'checked' : '' ?>>
                            <div class="radio_descrition">
                                <span class="radio-title bold">พร้อมใช้งาน</span>
                                <small>เผยแพร้</small>
                            </div>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="status" value="unpublish" <?= ($bookData['status'] ?? '') === 'unpublish' ? 'checked' : '' ?>>
                            <div class="radio_descrition">
                                <span class="radio-title bold">ระงับบัญชี</span>
                                <small>ระงับการเผยแพร่</small>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- == Preview Section == -->
            <div class="upload__preview__section">
                <div class="upload__area">
                    <!-- <div class="upload-container">
                        <div id="fileCount" class="file-count" style="display: none;">
                            <i class="fas fa-file-alt"></i> ไฟล์ที่เลือก: <span id="count">0</span> ไฟล์
                        </div>

                        <div class="upload-grid">
                            <div class="upload__image" id="imageUploadArea">
                                <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
                                    <p class="upload-text" id="bookFileName">อัปโหลดไฟล์รูปภาพหนังสือ</p>
                                    <p class="upload-note" id="uploadNote">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
                                    <i class="fa-solid fa-image image-icon" id="bookImageIcon"></i>
                                    <img id="bookThumbnail" class="preview-img" style="display: none;">
                                </div>
                                <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png"
                                    hidden>
                                <button class="btn-remove" id="removeBookImgBtn" style="display: none;"
                                    onclick="removeBookThumbnail(event)">
                                    <i class="fas fa-times"></i>
                                </button>
                                <div class="progress-container" id="imageProgressContainer">
                                    <div class="progress-bar">
                                        <div class="progress-fill" id="imageProgressFill"></div>
                                    </div>
                                    <div class="progress-text" id="imageProgressText">กำลังอัปโหลด... 0%</div>
                                </div>
                            </div>
                            <div class="upload__image" id="pdfUploadArea">
                                <div class="preview__image" id="pdfThumbnailPreview" onclick="triggerPdfInput()">
                                    <p class="upload-text" id="pdfFileName">อัปโหลดไฟล์ PDF</p>
                                    <p class="upload-note" id="pdfUploadNote">รองรับไฟล์ PDF ขนาดไม่เกิน 10MB</p>
                                    <i class="fa-solid fa-file-pdf pdf-icon" id="bookPdfIcon"></i>
                                </div>
                                <button class="btn-remove" id="removePdfBtn" style="display: none;"
                                    onclick="removePdf(event)">
                                    <i class="fas fa-times"></i>
                                </button>
                                <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden>
                                <div class="progress-container" id="pdfProgressContainer">
                                    <div class="progress-bar">
                                        <div class="progress-fill" id="pdfProgressFill"></div>
                                    </div>
                                    <div class="progress-text" id="pdfProgressText">กำลังอัปโหลด... 0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        let uploadedFiles = 0;

                        // Image Upload Functions
                        function triggerBookImageInput() {
                            document.getElementById('bookImgInput').click();
                        }

                        function triggerPdfInput() {
                            document.getElementById('pdfInput').click();
                        }

                        // File size formatter
                        function formatFileSize(bytes) {
                            if (bytes === 0) return '0 Bytes';
                            const k = 1024;
                            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                            const i = Math.floor(Math.log(bytes) / Math.log(k));
                            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                        }

                        // Update file count
                        function updateFileCount() {
                            const fileCount = document.getElementById('fileCount');
                            const countSpan = document.getElementById('count');
                            countSpan.textContent = uploadedFiles;

                            if (uploadedFiles > 0) {
                                fileCount.style.display = 'block';
                                fileCount.classList.add('fade-in');
                            } else {
                                fileCount.style.display = 'none';
                            }
                        }

                        // Simulate upload progress
                        function simulateUpload(progressFillId, progressTextId, progressContainerId, callback) {
                            const progressFill = document.getElementById(progressFillId);
                            const progressText = document.getElementById(progressTextId);
                            const progressContainer = document.getElementById(progressContainerId);

                            progressContainer.classList.add('show');

                            let progress = 0;
                            const interval = setInterval(() => {
                                progress += Math.random() * 15;
                                if (progress > 100) progress = 100;

                                progressFill.style.width = progress + '%';
                                progressText.textContent = `กำลังอัปโหลด... ${Math.round(progress)}%`;

                                if (progress >= 100) {
                                    clearInterval(interval);
                                    progressText.innerHTML = '<i class="fas fa-check success-check"></i> อัปโหลดสำเร็จ!';

                                    setTimeout(() => {
                                        progressContainer.classList.remove('show');
                                        if (callback) callback();
                                    }, 1500);
                                }
                            }, 200);
                        }

                        // Image preview function
                        function previewBookThumbnail(event) {
                            const file = event.target.files[0];
                            if (!file) return;

                            // Validate file type
                            if (!file.type.match('image/(jpeg|png)')) {
                                alert('กรุณาเลือกไฟล์รูปภาพ (JPG, PNG) เท่านั้น');
                                return;
                            }

                            // Validate file size (2MB)
                            if (file.size > 2 * 1024 * 1024) {
                                alert('ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB');
                                return;
                            }

                            const reader = new FileReader();
                            reader.onload = function (e) {
                                simulateUpload('imageProgressFill', 'imageProgressText', 'imageProgressContainer', () => {
                                    const thumbnail = document.getElementById('bookThumbnail');
                                    const fileName = document.getElementById('bookFileName');
                                    const uploadNote = document.getElementById('uploadNote');
                                    const imageIcon = document.getElementById('bookImageIcon');
                                    const removeBtn = document.getElementById('removeBookImgBtn');
                                    const uploadArea = document.getElementById('imageUploadArea');

                                    thumbnail.src = e.target.result;
                                    thumbnail.style.display = 'block';
                                    thumbnail.classList.add('fade-in');

                                    fileName.style.display = 'none';
                                    uploadNote.style.display = 'none';
                                    imageIcon.style.display = 'none';
                                    removeBtn.style.display = 'block';

                                    uploadArea.classList.add('pulse');
                                    setTimeout(() => uploadArea.classList.remove('pulse'), 1000);

                                    // Add file info
                                    let fileInfo = document.getElementById('imageFileInfo');
                                    if (!fileInfo) {
                                        fileInfo = document.createElement('div');
                                        fileInfo.id = 'imageFileInfo';
                                        fileInfo.className = 'file-info fade-in';
                                        document.getElementById('bookThumbnailPreview').appendChild(fileInfo);
                                    }

                                    fileInfo.innerHTML = `
                        <div class="file-name">${file.name}</div>
                        <div class="file-size">${formatFileSize(file.size)}</div>
                    `;

                                    if (uploadedFiles === 0) uploadedFiles = 1;
                                    else if (uploadedFiles === 1) uploadedFiles = 2;
                                    updateFileCount();
                                });
                            };
                            reader.readAsDataURL(file);
                        }

                        // PDF file name update
                        function updatePdfFileName(event) {
                            const file = event.target.files[0];
                            if (!file) return;

                            // Validate file type
                            if (!file.type.match('application/pdf')) {
                                alert('กรุณาเลือกไฟล์ PDF เท่านั้น');
                                return;
                            }

                            // Validate file size (10MB)
                            if (file.size > 10 * 1024 * 1024) {
                                alert('ขนาดไฟล์ PDF ต้องไม่เกิน 10MB');
                                return;
                            }

                            simulateUpload('pdfProgressFill', 'pdfProgressText', 'pdfProgressContainer', () => {
                                const fileName = document.getElementById('pdfFileName');
                                const uploadNote = document.getElementById('pdfUploadNote');
                                const pdfIcon = document.getElementById('bookPdfIcon');
                                const removeBtn = document.getElementById('removePdfBtn');
                                const uploadArea = document.getElementById('pdfUploadArea');

                                fileName.textContent = file.name;
                                fileName.style.color = '#4CAF50';
                                fileName.style.fontWeight = '600';

                                uploadNote.textContent = `ขนาดไฟล์: ${formatFileSize(file.size)}`;
                                uploadNote.style.color = '#666';

                                pdfIcon.style.color = '#4CAF50';
                                pdfIcon.classList.add('pulse');

                                removeBtn.style.display = 'block';

                                uploadArea.classList.add('pulse');
                                setTimeout(() => {
                                    uploadArea.classList.remove('pulse');
                                    pdfIcon.classList.remove('pulse');
                                }, 1000);

                                // Add file info
                                let fileInfo = document.getElementById('pdfFileInfo');
                                if (!fileInfo) {
                                    fileInfo = document.createElement('div');
                                    fileInfo.id = 'pdfFileInfo';
                                    fileInfo.className = 'file-info fade-in';
                                    document.getElementById('pdfThumbnailPreview').appendChild(fileInfo);
                                }

                                fileInfo.innerHTML = `
                    <div class="file-name">${file.name}</div>
                    <div class="file-size">${formatFileSize(file.size)}</div>
                `;

                                if (uploadedFiles === 0) uploadedFiles = 1;
                                else if (uploadedFiles === 1) uploadedFiles = 2;
                                updateFileCount();
                            });
                        }

                        // Remove image function  
                        function removeBookThumbnail(event) {
                            event.stopPropagation();

                            const thumbnail = document.getElementById('bookThumbnail');
                            const fileName = document.getElementById('bookFileName');
                            const uploadNote = document.getElementById('uploadNote');
                            const imageIcon = document.getElementById('bookImageIcon');
                            const removeBtn = document.getElementById('removeBookImgBtn');
                            const input = document.getElementById('bookImgInput');
                            const fileInfo = document.getElementById('imageFileInfo');

                            thumbnail.style.display = 'none';
                            thumbnail.src = '';
                            fileName.style.display = 'block';
                            fileName.textContent = 'อัปโหลดไฟล์รูปภาพหนังสือ';
                            uploadNote.style.display = 'block';
                            uploadNote.textContent = 'รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB';
                            imageIcon.style.display = 'block';
                            removeBtn.style.display = 'none';
                            input.value = '';

                            if (fileInfo) fileInfo.remove();

                            uploadedFiles = Math.max(0, uploadedFiles - 1);
                            updateFileCount();
                        }

                        // Remove PDF function
                        function removePdf(event) {
                            event.stopPropagation();

                            const fileName = document.getElementById('pdfFileName');
                            const uploadNote = document.getElementById('pdfUploadNote');
                            const pdfIcon = document.getElementById('bookPdfIcon');
                            const removeBtn = document.getElementById('removePdfBtn');
                            const input = document.getElementById('pdfInput');
                            const fileInfo = document.getElementById('pdfFileInfo');

                            fileName.textContent = 'อัปโหลดไฟล์ PDF';
                            fileName.style.color = '#333';
                            fileName.style.fontWeight = '600';
                            uploadNote.textContent = 'รองรับไฟล์ PDF ขนาดไม่เกิน 10MB';
                            uploadNote.style.color = '#666';
                            pdfIcon.style.color = '#667eea';
                            removeBtn.style.display = 'none';
                            input.value = '';

                            if (fileInfo) fileInfo.remove();

                            uploadedFiles = Math.max(0, uploadedFiles - 1);
                            updateFileCount();
                        }

                        // Drag and drop functionality
                        function setupDragAndDrop() {
                            const imageArea = document.getElementById('imageUploadArea');
                            const pdfArea = document.getElementById('pdfUploadArea');

                            // Image drag and drop
                            imageArea.addEventListener('dragover', (e) => {
                                e.preventDefault();
                                imageArea.classList.add('dragover');
                            });

                            imageArea.addEventListener('dragleave', () => {
                                imageArea.classList.remove('dragover');
                            });

                            imageArea.addEventListener('drop', (e) => {
                                e.preventDefault();
                                imageArea.classList.remove('dragover');

                                const files = e.dataTransfer.files;
                                if (files.length > 0 && files[0].type.match('image/(jpeg|png)')) {
                                    const input = document.getElementById('bookImgInput');
                                    input.files = files;
                                    previewBookThumbnail({ target: input });
                                }
                            });

                            // PDF drag and drop
                            pdfArea.addEventListener('dragover', (e) => {
                                e.preventDefault();
                                pdfArea.classList.add('dragover');
                            });

                            pdfArea.addEventListener('dragleave', () => {
                                pdfArea.classList.remove('dragover');
                            });

                            pdfArea.addEventListener('drop', (e) => {
                                e.preventDefault();
                                pdfArea.classList.remove('dragover');

                                const files = e.dataTransfer.files;
                                if (files.length > 0 && files[0].type === 'application/pdf') {
                                    const input = document.getElementById('pdfInput');
                                    input.files = files;
                                    updatePdfFileName({ target: input });
                                }
                            });
                        }

                        // Event listeners
                        document.getElementById('bookImgInput').addEventListener('change', previewBookThumbnail);
                        document.getElementById('pdfInput').addEventListener('change', updatePdfFileName);

                        // Initialize
                        document.addEventListener('DOMContentLoaded', () => {
                            setupDragAndDrop();
                            updateFileCount();
                        });
                    </script> -->
                    <!-- Book Image Upload -->
                    <div class="upload-box" id="imageBox" ondragover="handleDrag(event)"
                        ondragleave="handleLeave(event)" ondrop="handleDrop(event, 'image')">
                        <div class="upload-content" onclick="triggerUpload('image')">
                            <div class="upload-loading">
                                <div class="loading-bar" id="imageLoadingBar"></div>
                                <div class="loading-text" id="imageLoadingText">กำลังโหลด... <span
                                        id="imagePercent">0%</span></div>
                            </div>

                            <!-- Image Preview -->
                            <?php if (!empty($bookData['img'])): ?>
                                <img id="imagePreview" class="file-preview"
                                    src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= htmlspecialchars($bookData['img']) ?>" style="display: block;">
                            <?php else: ?>
                                <img id="imagePreview" class="file-preview" style="display: none;">
                                <i class="fa-solid fa-image upload-icon"></i>
                                <p class="upload-label">ลากหรือคลิกเพื่ออัปโหลดรูปภาพหนังสือ</p>
                                <p class="upload-sub">รองรับ JPG, PNG ไม่เกิน 2MB</p>
                            <?php endif; ?>

                        </div>

                        <input type="file" id="imageInput" name="book_img" accept="image/*" class="upload-input"
                            onchange="previewFile(event, 'image')" hidden>

                        <div class="remove-btn" id="removeImageBtn" onclick="removeFile('image')"
                            style="<?= !empty($bookData['img']) ? 'display: block;' : 'display: none;' ?>">
                            <i class="fas fa-x"></i>
                        </div>
                    </div>

                    <!-- PDF Upload -->
                    <div class="upload-box" id="pdfBox" ondragover="handleDrag(event)" ondragleave="handleLeave(event)"
                        ondrop="handleDrop(event, 'pdf')">
                        <div class="upload-content" onclick="triggerUpload('pdf')">
                            <div class="upload-loading">
                                <div class="loading-bar" id="pdfLoadingBar"></div>
                                <div class="loading-text" id="pdfLoadingText">กำลังโหลด... <span
                                        id="pdfPercent">0%</span></div>
                            </div>

                            <i class="fa-solid fa-file-pdf upload-icon pdf-icon" id="pdfIcon"></i>

                            <!-- PDF File Name -->
                            <?php if (!empty($bookData['pdfFile'])): ?>
                                <span id="pdfFileName" class="file-name"
                                    style="<?= !empty($bookData['pdfFile']) ? 'display: inline-block;' : 'display: none;' ?>">
                                    <?= htmlspecialchars($bookData['pdfFile']) ?>
                                </span>
                            <?php else: ?>
                                <span id="pdfFileName" class="file-name" style="display: none;">ยังไม่มีไฟล์ PDF</span>
                                <p class="upload-label">ลากหรือคลิกเพื่ออัปโหลด PDF</p>
                                <p class="upload-sub">รองรับ PDF ขนาดไม่เกิน 10MB</p>
                            <?php endif; ?>
                        </div>

                        <input type="file" id="pdfInput" name="pdf" accept="application/pdf" class="upload-input"
                            onchange="previewFile(event, 'pdf')" hidden>

                        <div class="remove-btn" id="removePdfBtn" onclick="removeFile('pdf')"
                            style="<?= !empty($bookData['pdfFile']) ? 'display: block;' : 'display: none;' ?>">
                            <i class="fas fa-x"></i>
                        </div>
                    </div>


                    <style>
                        .upload-box {
                            position: relative;
                            background: #fff;
                            border: 1px solid #e5e7eb;
                            border-radius: 16px;
                            width: 100%;
                            max-width: 420px;
                            height: 240px;
                            margin-bottom: 30px;
                            padding: 20px;
                            box-sizing: border-box;
                            cursor: pointer;
                            transition: 0.3s ease;
                            overflow: hidden;
                        }

                        .upload-box.success {
                            border-color: #10b981;
                            background-color: #f0fdf4;
                        }

                        .upload-box.dragover {
                            border-color: #3b82f6;
                            background-color: #e0f2fe;
                        }

                        .upload-content {
                            height: 100%;
                            display: flex;
                            flex-direction: column;
                            justify-content: center;
                            align-items: center;
                            text-align: center;
                            position: relative;
                        }

                        .upload-icon {
                            font-size: 40px;
                            color: #c4c4c4;
                            margin-bottom: 10px;
                        }

                        .pdf-icon {
                            color: #ef4444;
                        }

                        .upload-label {
                            font-size: 1rem;
                            color: #111827;
                            
                            margin-bottom: 4px;
                        }

                        .upload-sub {
                            font-size: 0.875rem;
                            color: #6b7280;
                        }

                        .file-name {
                            font-size: 1rem;
                            color: #111827;
                            
                            margin-bottom: 10px;
                        }

                        .file-preview {
                            width: 80px;
                            height: 80px;
                            object-fit: contain;
                            margin-bottom: 12px;
                            transition: opacity 0.3s ease;
                        }

                        .upload-input {
                            display: none;
                        }

                        .remove-btn {
                            position: absolute;
                            top: 12px;
                            right: 12px;
                            background: #f3f4f6;
                            color: #111;
                            border-radius: 50%;
                            width: 28px;
                            height: 28px;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            cursor: pointer;
                        }

                        .remove-btn:hover {
                            background: #e11d48;
                            color: #fff;
                        }

                        .upload-loading {
                            position: absolute;
                            top: 0;
                            left: 0;
                            width: 100%;
                            display: none;
                            flex-direction: column;
                            align-items: center;
                            justify-content: start;
                            padding-top: 20px;
                        }

                        .loading-bar {
                            height: 4px;
                            width: 0%;
                            background-color: #10b981;
                            transition: width 0.2s linear;
                            margin-bottom: 6px;
                        }

                        .loading-text {
                            font-size: 0.85rem;
                            color: #10b981;
                        }
                    </style>
                    <!-- IMAGE UPLOAD END -->
                    <!-- <div class="upload__preview__section">
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">คลิกหรือลากไฟล์มาวางที่นี่</div>
                            <div class="upload-subtext">รองรับไฟล์ JPG, PNG, GIF, PDF (ขนาดไม่เกิน 10MB)</div>
                            <input type="file" id="fileInput" name="uploads[]" multiple accept="image/*,.pdf">
                        </div>

                        <div class="file-grid" id="fileGrid"></div>
                    </div>  -->
                </div>
            </div>
        </div>

        <div class="form__input__area">
            <div class="form__buttons">
                <a href="javascript:history.back()" class="btn-secondary"><span class="bold">ยกเลิก</span></a>
                <button type="submit" class="btn-primary"><span class="bold">บันทึก</span></button>
            </div>
        </div>
    </form>

    <script>function triggerUpload(type) {
            document.getElementById(type + 'Input').click();
        }

        function handleDrag(event) {
            event.preventDefault();
            event.currentTarget.classList.add('dragover');
        }

        function handleLeave(event) {
            event.currentTarget.classList.remove('dragover');
        }

        function handleDrop(event, type) {
            event.preventDefault();
            const box = document.getElementById(type + 'Box');
            const input = document.getElementById(type + 'Input');
            box.classList.remove('dragover');

            const file = event.dataTransfer.files[0];
            if (!file) return;

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            input.files = dataTransfer.files;

            previewFile({ target: input }, type);
        }

        function previewFile(event, type) {
            const file = event.target.files[0];
            if (!file) return;

            const box = document.getElementById(type + 'Box');
            const loading = document.getElementById(type + 'LoadingBar');
            const percentText = document.getElementById(type + 'Percent');
            const loadingWrap = box.querySelector('.upload-loading');
            const removeBtn = document.getElementById('remove' + capitalize(type) + 'Btn');

            loadingWrap.style.display = 'flex';
            hideElements(type);
            removeBtn.style.display = 'none';
            loading.style.width = '0%';
            percentText.textContent = '0%';

            let percent = 0;
            const interval = setInterval(() => {
                percent += Math.floor(Math.random() * 20) + 10;
                if (percent >= 100) percent = 100;
                loading.style.width = percent + '%';
                percentText.textContent = percent + '%';

                if (percent >= 100) {
                    clearInterval(interval);
                    setTimeout(() => {
                        loadingWrap.style.display = 'none';
                        showPreview(file, type);
                        box.classList.add('success');
                        removeBtn.style.display = 'flex';
                    }, 200);
                }
            }, 80);
        }

        function showPreview(file, type) {
            if (type === 'image') {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else if (type === 'pdf') {
                const icon = document.getElementById('pdfIcon');
                const name = document.getElementById('pdfFileName');

                if (icon) icon.style.display = 'inline-block';
                if (name) {
                    name.textContent = file.name;
                    name.style.display = 'inline-block';
                }
            }
        }

        function removeFile(type) {
            const input = document.getElementById(type + 'Input');
            const box = document.getElementById(type + 'Box');
            const removeBtn = document.getElementById('remove' + capitalize(type) + 'Btn');

            input.value = '';
            removeBtn.style.display = 'none';
            box.classList.remove('success');

            if (type === 'image') {
                document.getElementById('imagePreview').style.display = 'none';
            } else if (type === 'pdf') {
                const icon = document.getElementById('pdfIcon');
                const name = document.getElementById('pdfFileName');
                icon.style.display = 'none';
                name.textContent = 'ยังไม่มีไฟล์ PDF';
                name.style.display = 'none';
            }

            showElements(type);
        }

        function hideElements(type) {
            const box = document.getElementById(type + 'Box');
            box.querySelectorAll('.upload-icon, .upload-label, .upload-sub, .file-name').forEach(el => {
                if (el && el.style) el.style.display = 'none';
            });
        }

        function showElements(type) {
            const box = document.getElementById(type + 'Box');
            box.querySelectorAll('.upload-icon, .upload-label, .upload-sub, .file-name').forEach(el => {
                if (el && el.style) el.style.display = 'block';
            });
        }

        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>


    <!-- <script>
        document.querySelectorAll('.upload-trigger').forEach(el => {
            el.addEventListener('click', function () {
                const type = this.dataset.type;
                const input = document.querySelector(`.file-input[data-type="${type}"]`);
                input.click();
            });
        });

        document.querySelectorAll('.file-input').forEach(input => {
            input.addEventListener('change', function (event) {
                const type = this.dataset.type;
                const file = this.files[0];
                if (!file) return;

                const container = this.closest('.upload__image');
                const previewImage = container.querySelector('.preview-img');
                const fileNameEl = container.querySelector('.file-name');
                const removeBtn = container.querySelector('.btn-remove');
                const text = container.querySelector('.upload-text');
                const note = container.querySelector('.upload-note');
                const icon = container.querySelector('.file-icon');

                if (type === 'image') {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                        previewImage.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else if (type === 'pdf') {
                    fileNameEl.textContent = file.name;
                    fileNameEl.classList.add('pdf-uploaded');
                }

                container.style.background = '#f0fdf4';
                container.style.borderColor = '#10b981';
                removeBtn.style.display = 'inline-block';

                if (text) text.style.display = 'none';
                if (note) note.style.display = 'none';
                if (icon) icon.style.display = 'none';
            });
        });

        function removeUpload(event, type) {
            event.stopPropagation();
            const container = event.target.closest('.upload__image');
            const input = container.querySelector(`.file-input[data-type="${type}"]`);
            const previewImage = container.querySelector('.preview-img');
            const fileNameEl = container.querySelector('.file-name');
            const removeBtn = container.querySelector('.btn-remove');
            const text = container.querySelector('.upload-text');
            const note = container.querySelector('.upload-note');
            const icon = container.querySelector('.file-icon');

            input.value = '';
            removeBtn.style.display = 'none';
            container.style.background = '#fafafa';
            container.style.borderColor = '#e5e5e5';

            if (type === 'image' && previewImage) {
                previewImage.src = '';
                previewImage.style.display = 'none';
            }

            if (type === 'pdf' && fileNameEl) {
                fileNameEl.textContent = 'อัพโหลดไฟล์ PDF';
                fileNameEl.classList.remove('pdf-uploaded');
            }

            if (text) text.style.display = 'block';
            if (note) note.style.display = 'block';
            if (icon) icon.style.display = 'inline-block';
        }
    </script> -->


    <!-- <script>
        // Image Preview Function
        function triggerBookImageInput() {
            document.getElementById('bookImgInput').click();
        }

        // Function to trigger PDF input
        function triggerPdfInput() {
            document.getElementById('pdfInput').click();
        }

        function previewBookThumbnail(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('bookThumbnailPreview');
            const thumbnail = document.getElementById('bookThumbnail');
            const removeBtn = document.getElementById('removeBookImgBtn');
            const uploadText = document.getElementById('bookFileName');
            const uploadNote = document.getElementById('uploadNote');
            const pdfIcon = document.getElementById('bookPdfIcon');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    thumbnail.src = e.target.result;
                    thumbnail.style.display = 'block';
                    removeBtn.style.display = 'block';
                    preview.classList.add('has-image');

                    // Hide upload text and icon
                    uploadText.style.display = 'none';
                    uploadNote.style.display = 'none';
                    pdfIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        function removeBookThumbnail(event) {
            event.stopPropagation();
            const preview = document.getElementById('bookThumbnailPreview');
            const thumbnail = document.getElementById('bookThumbnail');
            const removeBtn = document.getElementById('removeBookImgBtn');
            const uploadText = document.getElementById('bookFileName');
            const uploadNote = document.getElementById('uploadNote');
            const pdfIcon = document.getElementById('bookPdfIcon');
            const input = document.getElementById('bookImgInput');

            thumbnail.style.display = 'none';
            removeBtn.style.display = 'none';
            preview.classList.remove('has-image');
            input.value = '';

            // Show upload text and icon
            uploadText.style.display = 'block';
            uploadNote.style.display = 'block';
            pdfIcon.style.display = 'block';
        }

        // PDF Upload Function
        function updatePdfFileName(event) {
            const file = event.target.files[0];
            const fileName = document.getElementById('pdfFileName');
            const removeBtn = document.getElementById('removePdfBtn');
            const uploadArea = document.querySelector('.upload__pdf');
            const uploadText = document.getElementById('pdf-text');
            const uploadNote = document.getElementById('uploadNote');
            const pdfIcon = document.getElementById('bookPdfIcon');

            if (file) {
                fileName.textContent = file.name;
                fileName.classList.add('pdf-uploaded');
                removeBtn.style.display = 'inline-block';
                uploadArea.style.background = '#f0fdf4';
                uploadArea.style.borderColor = '#10b981';

                uploadText.style.display = 'none';
                uploadNote.style.display = 'none';
                pdfIcon.style.display = 'none';
            }
        }

        function removePdf(event) {
            event.stopPropagation();
            const fileName = document.getElementById('pdfFileName');
            const removeBtn = document.getElementById('removePdfBtn');
            const input = document.getElementById('pdfInput');
            const uploadArea = document.querySelector('.upload__pdf');

            fileName.textContent = 'อัพโหลดไฟล์ PDF';
            fileName.classList.remove('pdf-uploaded');
            removeBtn.style.display = 'none';
            input.value = '';
            uploadArea.style.background = '#fafafa';
            uploadArea.style.borderColor = '#e5e5e5';
        }
    </script> -->
</section>