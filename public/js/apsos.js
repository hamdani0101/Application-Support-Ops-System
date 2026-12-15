document.addEventListener('DOMContentLoaded', function () {
    // Initialize Materialize components (for any elements that use them)
    if (window.M && typeof M.AutoInit === 'function') {
        M.AutoInit();
    }
    if (window.M && M.updateTextFields) {
        M.updateTextFields();
    }

    // Mobile nav toggle
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.querySelector('.nav-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            menu.classList.toggle('is-open');
            toggle.classList.toggle('is-open');
        });
    }

    // Auto-dismiss flash messages
    var flashes = document.querySelectorAll('.flash-message');
    if (flashes.length) {
        setTimeout(function () {
            flashes.forEach(function (el) {
                el.style.transition = 'opacity .4s ease';
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 400);
            });
        }, 4000);
    }
});
