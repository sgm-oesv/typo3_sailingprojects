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

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
        var box = gallery.querySelector('[data-gallery-lightbox]');
        var items = Array.prototype.slice.call(gallery.querySelectorAll('[data-gallery-item]'));
        var img = box ? box.querySelector('[data-gallery-img]') : null;
        var titleEl = box ? box.querySelector('[data-gallery-title]') : null;
        var descEl = box ? box.querySelector('[data-gallery-description]') : null;
        if (!box || !img || !titleEl || !descEl || items.length === 0) {
            return;
        }

        var current = 0;
        var trigger = null;
        var closeBtn = box.querySelector('.sailingprojects-gallery-lightbox__close');
        var prev = box.querySelector('[data-gallery-prev]');
        var next = box.querySelector('[data-gallery-next]');

        function show(i) {
            current = (i + items.length) % items.length;
            var item = items[current];
            img.src = item.getAttribute('data-src');
            img.alt = item.getAttribute('data-alt') || '';
            titleEl.textContent = item.getAttribute('data-title') || '';
            descEl.textContent = item.getAttribute('data-description') || '';
            titleEl.style.display = titleEl.textContent ? '' : 'none';
            descEl.style.display = descEl.textContent ? '' : 'none';
        }

        function open(i, btn) {
            trigger = btn;
            show(i);
            box.hidden = false;
            document.body.style.overflow = 'hidden';
            if (closeBtn) {
                closeBtn.focus();
            }
        }

        function close() {
            if (box.hidden) {
                return;
            }
            box.hidden = true;
            document.body.style.overflow = '';
            img.removeAttribute('src');
            if (trigger) {
                trigger.focus();
            }
        }

        gallery.querySelectorAll('[data-gallery-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                open(parseInt(btn.getAttribute('data-gallery-open'), 10) || 0, btn);
            });
        });
        box.querySelectorAll('[data-gallery-close]').forEach(function (el) {
            el.addEventListener('click', close);
        });

        if (prev && next) {
            prev.hidden = items.length < 2;
            next.hidden = items.length < 2;
            prev.addEventListener('click', function () { show(current - 1); });
            next.addEventListener('click', function () { show(current + 1); });
        }

        document.addEventListener('keydown', function (event) {
            if (box.hidden) {
                return;
            }
            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowLeft' && items.length > 1) {
                show(current - 1);
            } else if (event.key === 'ArrowRight' && items.length > 1) {
                show(current + 1);
            }
        });
    });
});
