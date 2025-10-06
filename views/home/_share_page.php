<!-- HEADER SECTON -->
<div class="share">
    <div class="sharePage-header">
        <span class="sharePage-title bold">แชร์เว็บไซต์</span>
    </div>
    <div class="sharePage-content">
        <div class="share-icon">
            <i class="fa-solid fa-share iconShare"></i>
            <span class="share-text bold">คัดลอกลิงก์</span>
        </div>
        <div class="link-field">
            <i class="fa-solid fa-link"></i>
            <input type="text" id="share-link" value="<?= BASE_URL; ?>" readonly />
            <button class="copy-button" id="copy-btn">Copy</button>
        </div>
    </div>
</div>

<!-- Copy success message -->
<div class="copy-success" id="copy-message">คัดลอกลิงก์แล้ว!</div>

<script src="<?= BASE_URL; ?>/assets/js/script.js"></script>
<script>
    document.getElementById("copy-btn").addEventListener("click", function () {
        var copyText = document.getElementById("share-link");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");

        var copyMessage = document.getElementById("copy-message");
        copyMessage.classList.add("show");
        setTimeout(() => {
            copyMessage.classList.remove("show");
        }, 3000);
    });
</script>