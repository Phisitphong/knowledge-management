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

<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/views/ManageBook/Alert.php';
?>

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
            <div class="form__input__area">
                <div class="form__subheader">
                    <h4 class="bold">ข้อมูลหนังสือ</h4>
                    <p>กรอกข้อมูลหนังสือ</p>
                </div>
                <div class="form-group">
                    <label for="bookTitle">ชื่อหนังสือ *</label>
                    <input class="bookname" type="text" id="bookTitle" name="book_name"
                        value="<?= isset($bookData['book_name']) ? htmlspecialchars($bookData['book_name']) : ''; ?>"
                        required placeholder="กรอกชื่อหนังสือ">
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
                        <h4 class="bold">สถานะของหนังสือ</h4>
                        <p>กำหนดสถานะของหนังสือ</p>
                    </div>
                    <div class="radio-group">
                        <label>
                            <div class="radio-select">
                                <input type="radio" name="status" value="publish" <?= ($bookData['status'] ?? '') === 'publish' ? 'checked' : '' ?>>

                            </div>
                            <div class="radio_descrition">
                                <span class="radio-title bold">พร้อมใช้งาน</span>
                                <small>เผยแพร้</small>
                            </div>
                        </label>
                        <label>
                            <div class="radio-select">
                                <input type="radio" name="status" value="unpublish" <?= ($bookData['status'] ?? '') === 'unpublish' ? 'checked' : '' ?>>

                            </div>
                            <div class="radio_descrition">
                                <span class="radio-title bold">ระงับการเผยแพร่</span>
                                <small>ระงับการเผยแพร่</small>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <!-- == Preview Section == -->
            <div class="upload__preview__section">
                <div class="upload__area">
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
                                    src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= htmlspecialchars($bookData['img']) ?>"
                                    style="display: block;">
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
</section>