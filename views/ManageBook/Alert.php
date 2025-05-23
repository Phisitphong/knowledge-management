<?php if (isset($_SESSION['successAlert'])): ?>
<div class="popup-alert success">
    <span><?php echo $_SESSION['successAlert']; ?></span>
    <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    <?php unset($_SESSION['successAlert']); ?>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['errorAlert'])): ?>
    <div class="popup-alert error">
        <span><?php echo $_SESSION['errorAlert']; ?></span>
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
        <?php unset($_SESSION['errorAlert']); ?>
    </div>
<?php endif; ?>