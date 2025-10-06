// เลือกไฟล์รูป
document.getElementById("imgInput").addEventListener("change", function () {
    const fileName = this.files[0].name;
    document.getElementById("file-chosen-img").textContent = fileName;
});

// เลือกไฟล์ PDF
document.getElementById("pdfInput").addEventListener("change", function () {
    const fileName = this.files[0].name;
    document.getElementById("file-chosen-pdf").textContent = fileName;
    document.querySelector(".icons").classList.add("display");
});
