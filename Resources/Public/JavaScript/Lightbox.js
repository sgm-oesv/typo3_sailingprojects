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

// Galerie-Lightbox (Fullscreen, mit Titel/Beschreibung, Prev/Next)
document.addEventListener('DOMContentLoaded', function () {
    var box = document.querySelector('[data-gallery-lightbox]');
    if (!box) {
        return;
    }
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-item]'));
    var img = box.querySelector('[data-gallery-img]');
    var titleEl = box.querySelector('[data-gallery-title]');
    var descEl = box.querySelector('[data-gallery-description]');
    var current = 0;

    function show(i) {
        if (items.length === 0) {
            return;
        }
        current = (i + items.length) % items.length;
        var item = items[current];
        img.src = item.getAttribute('data-src');
        img.alt = item.getAttribute('data-alt') || '';
        titleEl.textContent = item.getAttribute('data-title') || '';
        descEl.textContent = item.getAttribute('data-description') || '';
        titleEl.style.display = titleEl.textContent ? '' : 'none';
        descEl.style.display = descEl.textContent ? '' : 'none';
    }
    function open(i) {
        show(i);
        box.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function close() {
        box.hidden = true;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-gallery-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            open(parseInt(btn.getAttribute('data-gallery-open'), 10) || 0);
        });
    });
    box.querySelectorAll('[data-gallery-close]').forEach(function (el) {
        el.addEventListener('click', close);
    });
    var prev = box.querySelector('[data-gallery-prev]');
    var next = box.querySelector('[data-gallery-next]');
    if (prev) {
        prev.addEventListener('click', function () { show(current - 1); });
    }
    if (next) {
        next.addEventListener('click', function () { show(current + 1); });
    }
    document.addEventListener('keydown', function (event) {
        if (box.hidden) {
            return;
        }
        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowLeft') {
            show(current - 1);
        } else if (event.key === 'ArrowRight') {
            show(current + 1);
        }
    });
});
