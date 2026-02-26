// js/main.js
document.addEventListener('DOMContentLoaded', function () {
    // Example: auto-hide flash messages
    const flash = document.querySelector('.flash-message');
    if (flash) {
        setTimeout(() => flash.style.display = 'none', 5000);
    }
});
