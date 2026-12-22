document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-slider]').forEach(function (slider) {
        var track = slider.querySelector('[data-slider-track]');
        var slides = slider.querySelectorAll('[data-slider-slide]');
        var prev = slider.querySelector('[data-slider-prev]');
        var next = slider.querySelector('[data-slider-next]');
        if (!track || slides.length === 0) {
            return;
        }
        var index = 0;
        function show(i) {
            index = (i + slides.length) % slides.length;
            track.style.transform = 'translateX(-' + index * 100 + '%)';
        }
        if (prev) {
            prev.addEventListener('click', function () {
                show(index - 1);
            });
        }
        if (next) {
            next.addEventListener('click', function () {
                show(index + 1);
            });
        }

        // Swipe/Touch: Finger nach links -> nächster Slide, nach rechts -> vorheriger
        var touchStartX = null;
        var SWIPE_THRESHOLD = 40;
        slider.addEventListener('touchstart', function (event) {
            if (event.touches.length === 1) {
                touchStartX = event.touches[0].clientX;
            }
        }, { passive: true });
        slider.addEventListener('touchend', function (event) {
            if (touchStartX === null) {
                return;
            }
            var deltaX = event.changedTouches[0].clientX - touchStartX;
            touchStartX = null;
            if (Math.abs(deltaX) < SWIPE_THRESHOLD) {
                return;
            }
            if (deltaX < 0) {
                show(index + 1);
            } else {
                show(index - 1);
            }
        });
    });
});
