<!-- Pagination -->
<?php if ($totalPages > 1) : ?>
    <div class="pagination">
        <?php
        // สร้างลิงก์สำหรับการแบ่งหน้า
        $queryString = '';
        if (!empty($book_name)) {
            $queryString .= '&book_name=' . urlencode($book_name);
        }
        if (!empty($category)) {
            $queryString .= '&category=' . urlencode($category);
        }
        ?>

        <?php if ($currentPage > 1) : ?>
            <a href="?page=1<?php echo $queryString; ?>">&laquo;</a>
            <a href="?page=<?php echo $currentPage - 1; ?><?php echo $queryString; ?>">&lsaquo;</a>
        <?php endif; ?>

        <?php
        // แสดงลิงก์สำหรับทุกหน้า
        for ($i = 1; $i <= $totalPages; $i++) :
            if ($i == $currentPage) : ?>
                <a class='active'><?php echo $i; ?></a>
            <?php else : ?>
                <a href="?page=<?php echo $i; ?><?php echo $queryString; ?>"><?php echo $i; ?></a>
        <?php
            endif;
        endfor;
        ?>

        <?php if ($currentPage < $totalPages) : ?>
            <a href="?page=<?php echo $currentPage + 1; ?><?php echo $queryString; ?>">&rsaquo;</a>
            <a href="?page=<?php echo $totalPages; ?><?php echo $queryString; ?>">&raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.querySelector('.slider-track');
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');

        let currentIndex = 0; // กำหนดตำแหน่งเริ่มต้นของ slider ที่เล่มแรก
        const totalSlides = slides.length; // จำนวนเล่มทั้งหมด

        function updateSliderPosition() {
            if (currentIndex < totalSlides - 3) {
                // เลื่อนไปแสดงทีละเล่มตามปกติ
                slider.style.transform = `translateX(-${currentIndex * slides[0].offsetWidth}px)`;
            } else {
                // เมื่อถึงเล่มสุดท้าย (เล่มที่ 4, 5, 6) ให้แสดง 3 เล่มนี้พร้อมกัน
                slider.style.transform = `translateX(-${(totalSlides - 3) * slides[0].offsetWidth}px)`;
            }

            // ซ่อนปุ่ม prev ถ้าอยู่ที่เล่มแรก
            prevBtn.style.visibility = currentIndex === 0 ? 'hidden' : 'visible';

            // ซ่อนปุ่ม next ถ้าถึงเล่มสุดท้าย
            nextBtn.style.visibility = currentIndex >= totalSlides - 3 ? 'visible' : 'visible';

            // ปรับให้ปุ่ม next กดไม่ได้เมื่อถึง 3 เล่มสุดท้าย
            nextBtn.disabled = currentIndex >= totalSlides - 3;
            prevBtn.disabled = currentIndex === 0;
        }

        nextBtn.addEventListener('click', () => {
            // เลื่อนไปข้างหน้า
            if (currentIndex < totalSlides - 3) {
                currentIndex++;
            } else {
                currentIndex = 0; // เมื่อถึงสุดท้าย ให้กลับไปเริ่มที่เล่มแรก
            }
            updateSliderPosition();
        });

        prevBtn.addEventListener('click', () => {
            // เลื่อนย้อนกลับ
            if (currentIndex > 0) {
                currentIndex--;
            } else {
                currentIndex = totalSlides - 3; // เมื่ออยู่ที่เล่มแรก ให้กลับไปที่เล่มสุดท้ายที่แสดง
            }
            updateSliderPosition();
        });

        // การเลื่อนอัตโนมัติ
        setInterval(() => {
            if (currentIndex < totalSlides - 3) {
                currentIndex++;
            } else {
                currentIndex = 0; // ถ้าเลื่อนไปถึงสุดท้ายก็กลับไปเริ่มใหม่
            }
            updateSliderPosition();
        }, 3000); // ทุก ๆ 3 วินาทีจะเลื่อน

        // เริ่มต้นการแสดง
        updateSliderPosition();
    });
</script>

<div class="slider-container">
    <div class="slider">
        <div class="slider-track">
            <?php foreach ($book as $index => $value) : ?>
                <div class="slide">
                    <div class="card">
                        <div class="card-header">
                            <span class="card-number"># <?= $index + 1 ?></span>
                            <img class="book-image"
                                src="<?= BASE_URL; ?>/assets/uploads/thumbnail/<?= htmlspecialchars($value['img']); ?>"
                                alt="<?= htmlspecialchars($value['book_name']); ?>">
                        </div>
                        <div class="card-footer">
                            <a href="editData.php?id=<?= htmlspecialchars($value['id']) ?>"
                                class="btn btn-edit"
                                title="แก้ไข">
                                <i class="fa-solid fa-pen-to-square"></i> แก้ไข
                            </a>
                            <button class="btn btn-delete"
                                onclick="confirmDelete(<?= htmlspecialchars($value['id']); ?>)">
                                <i class="fa-solid fa-trash"></i> ลบ
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="slider-controls">
        <button class="slider-btn prev-btn">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slider-btn next-btn">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<!-- <style>
                :root {
                    --bg-primary: #ffffff;
                    --bg-secondary: #f5f5f7;
                    --text-primary: #1d1d1f;
                    --text-secondary: #86868b;
                    --border-color: #d2d2d7;
                }


                .slider-container {
                    width: 100%;
                    max-width: 1200px;
                    position: relative;
                }

                .slider {
                    display: flex;
                    overflow: hidden;
                    scroll-behavior: smooth;
                    scroll-snap-type: x mandatory;
                }

                .slider-track {
                    display: flex;
                    width: 100%;
                    transition: transform 0.5s ease;
                }

                .slide {
                    flex: 0 0 calc(100% / 3);
                    scroll-snap-align: start;
                    padding: 15px;
                    display: flex;
                    justify-content: center;
                }

                @media (max-width: 1024px) {
                    .slide {
                        flex: 0 0 calc(100% / 2);
                    }
                }

                @media (max-width: 768px) {
                    .slide {
                        flex: 0 0 100%;
                    }
                }

                .card {
                    background-color: var(--bg-primary);
                    border-radius: 20px;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
                    width: 100%;
                    max-width: 350px;
                    overflow: hidden;
                    border: 1px solid var(--border-color);
                    transition: transform 0.3s ease;
                }

                .card-header {
                    position: relative;
                    height: 250px;
                }

                .card-number {
                    position: absolute;
                    top: 15px;
                    left: 15px;
                    background-color: rgba(0, 0, 0, 0.5);
                    color: white;
                    padding: 5px 10px;
                    border-radius: 20px;
                    font-size: 0.8rem;
                    z-index: 10;
                }

                .book-image {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }

                .card-footer {
                    display: flex;
                    justify-content: space-between;
                    padding: 15px;
                    background-color: var(--bg-secondary);
                }

                .btn {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 8px;
                    padding: 10px 15px;
                    border-radius: 10px;
                    text-decoration: none;
                    font-weight: 500;
                    transition: background-color 0.3s ease;
                }

                .btn-edit {
                    background-color: #4CAF50;
                    color: white;
                }

                .btn-delete {
                    background-color: #F44336;
                    color: white;
                    border: none;
                    cursor: pointer;
                }

                .slider-controls {
                    display: flex;
                    justify-content: center;
                    margin-top: 20px;
                }

                .slider-btn {
                    background-color: var(--text-secondary);
                    color: white;
                    border: none;
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 10px;
                    cursor: pointer;
                    transition: background-color 0.3s ease;
                }

                .slider-btn:hover {
                    background-color: var(--text-primary);
                }
            </style> -->