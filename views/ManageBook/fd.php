<div class="upload__area">
    <!-- IMAGE UPLOAD -->
    <div class="upload__image">
        <div class="preview__image" id="bookThumbnailPreview" onclick="triggerBookImageInput()">
            <?php if (isset($bookData) && !empty($bookData['img'])): ?>
                <img src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= $bookData['img']; ?>" id="bookThumbnail"
                    class="preview-img">
            <?php else: ?>
                <p class="upload-text" id="bookFileName">อัปโหลดไฟล์รูปภาพหนังสือ</p>
                <p class="upload-note" id="uploadNote">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
                <i class="fa-solid fa-file-pdf pdf-icon" id="bookPdfIcon"></i>
                <img id="bookThumbnail" class="preview-img" style="display: none;">
            <?php endif; ?>
        </div>
        <input type="file" id="bookImgInput" name="book_img" accept="image/jpeg, image/png" hidden
            onchange="previewBookThumbnail(event)">
        <button class="btn-remove" id="removeBookImgBtn" style="display: none;" onclick="removeBookThumbnail(event)">
            <i class="fas fa-x"></i>
        </button>
    </div>
    <!-- IMAGE UPLOAD END -->
    <div class="form-section">
        <div class="upload-area" id="uploadArea">
            <div class="upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <div class="upload-text">คลิกหรือลากไฟล์มาวางที่นี่</div>
            <div class="upload-subtext">รองรับไฟล์ JPG, PNG, GIF, PDF (ขนาดไม่เกิน 10MB)</div>
            <input type="file" id="fileInput" multiple accept="image/*,.pdf">
        </div>

        <div id="fileCount" class="file-count" style="display: none;">
            <i class="fas fa-file-alt"></i> ไฟล์ที่เลือก: <span id="count">0</span> ไฟล์
        </div>

        <div class="file-grid" id="fileGrid"></div>
    </div>
    <!-- PDF Upload -->
    <div class="upload__pdf">
        <div class="pdf__preview">
            <i class="fa-solid fa-file-pdf pdf-icon"></i>
        </div>
        <span class="file-name" id="pdfFileName">
            <?php echo isset($bookData['pdfFile']) ? htmlspecialchars($bookData['pdfFile']) : 'อัพโหลดไฟล์ PDF'; ?>
        </span>
        <label for="pdfInput" class="btn-upload">เพิ่มไฟล์ PDF</label>
        <span class="btn-remove" id="removePdfBtn" style="display: none;" onclick="removePdf(event)">
            <i class="fas fa-x"></i>
        </span>
        <input type="file" id="pdfInput" name="pdf" accept="application/pdf" hidden onchange="updatePdfFileName(event)">
    </div>
</div>



<!-- <div class="container1">
        <label for="pdf-upload">อัปโหลดไฟล์ PDF</label>
        <input type="file" id="pdf-upload" accept="application/pdf" required>

        <button type="submit">บันทึกข้อมูล</button>
        </form>

        <div id="pdf-preview">
            <p>Preview หน้าแรกของ PDF:</p>
            <canvas id="pdf-canvas"></canvas>
        </div>
    </div>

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
    </script> -->