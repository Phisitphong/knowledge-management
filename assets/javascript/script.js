// var modalBtns = document.querySelectorAll('.modal-open');

// modalBtns.forEach(function (btn) {
//     btn.onclick = function () {
//         var modal = btn.getAttribute('data-modal');

//         // document.getElementById(modal).style.display = "block";
//         document.getElementById(modal).classList.add("show");
//     };
// });



// // Toggle
// function toggleHam(x) {
//     x.classList.toggle("change");

//     let myMenu = document.getElementById('mymenu');
//     if (myMenu.className === "menus") {
//         myMenu.className += " menus-active";
//     } else {
//         myMenu.className = "menus";
//     }
// }


// document.addEventListener('DOMContentLoaded', function () {
//     const copyButton = document.getElementById('copy-btn');
//     const shareLink = document.getElementById('share-link');
//     const copyMessage = document.getElementById('copy-message');
//     const closeButton = document.getElementById('close');

//     // Copy link function
//     copyButton.addEventListener('click', function () {
//         // Select the link text
//         shareLink.select();
//         shareLink.setSelectionRange(0, 99999); // For mobile devices

//         // Copy to clipboard
//         navigator.clipboard.writeText(shareLink.value).then(function () {
//             // Show success message
//             copyMessage.classList.add('show');

//             // Change button text temporarily
//             copyButton.textContent = 'Copied!';

//             // Hide message after 2 seconds
//             setTimeout(function () {
//                 copyMessage.classList.remove('show');
//                 copyButton.textContent = 'Copy';
//             }, 2000);
//         }).catch(function () {
//             // Fallback for older browsers
//             document.execCommand('copy');
//             copyMessage.classList.add('show');
//             copyButton.textContent = 'Copied!';

//             setTimeout(function () {
//                 copyMessage.classList.remove('show');
//                 copyButton.textContent = 'Copy';
//             }, 2000);
//         });
//     });

//     // Close button functionality (can be customized based on your needs)
//     closeButton.addEventListener('click', function () {
//         alert('Close button clicked. Add your close functionality here.');
//     });
// });
