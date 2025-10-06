// Find all buttons that close modals
const modalCloseButtons = document.querySelectorAll("#close");

// Find all modals
const modals = document.querySelectorAll(".modalInfo");

// Add function to open modals
modalOpenButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        const modalId = button.getAttribute("data-modal");
        const modal = document.getElementById("modal" + modalId);
        modal.style.display = "flex";

        // Add overflow: hidden and padding-right: 15px to <body>
        document.body.style.overflow = "hidden";
        document.body.style.paddingRight = "15px";
    });
});

// Add function to close modals
modalCloseButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        const modal = button.closest(".modalInfo");
        modal.style.display = "none";

        // Remove overflow: hidden and padding-right: 15px from <body>
        document.body.style.overflow = "";
        document.body.style.paddingRight = "";
    });
});

// Close modals when clicked on the background
modals.forEach(function (modal) {
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";

            // Remove overflow: hidden and padding-right: 15px from <body>
            document.body.style.overflow = "";
            document.body.style.paddingRight = "";
        }
    });
});
