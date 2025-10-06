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