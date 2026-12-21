/**
 * Lightbox: Öffnen per Klick auf [data-lightbox-target], Schließen über
 * [data-lightbox-close] (Backdrop/Close-Button) oder Escape.
 */
document.addEventListener('DOMContentLoaded', function () {
    function closeBox(box) {
        box.hidden = true;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-lightbox-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var box = document.getElementById(btn.getAttribute('data-lightbox-target'));
            if (!box) {
                return;
            }
            box.hidden = false;
            document.body.style.overflow = 'hidden';
            var closeBtn = box.querySelector('.sailingprojects-lightbox__close');
            if (closeBtn) {
                closeBtn.focus();
            }
        });
    });

    document.querySelectorAll('.sailingprojects-lightbox').forEach(function (box) {
        box.querySelectorAll('[data-lightbox-close]').forEach(function (el) {
            el.addEventListener('click', function () {
                closeBox(box);
            });
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        document.querySelectorAll('.sailingprojects-lightbox:not([hidden])').forEach(closeBox);
    });
});
