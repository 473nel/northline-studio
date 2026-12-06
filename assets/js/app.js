/* Northline Studio — small progressive enhancements. */
(function () {
    'use strict';

    // Bootstrap tooltips (services page badges).
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // Live character counters for any textarea with data-counter.
    document.querySelectorAll('textarea[data-counter]').forEach(function (field) {
        var target = document.querySelector(field.getAttribute('data-counter'));
        if (!target) { return; }
        var max = field.getAttribute('maxlength') || '';
        var update = function () {
            target.textContent = field.value.length + ' / ' + max;
        };
        field.addEventListener('input', update);
        update();
    });

    // Project filter on the work page.
    var grid = document.getElementById('work-grid');
    if (grid) {
        var buttons = document.querySelectorAll('.filter-btn');
        var items = grid.querySelectorAll('.work-item');
        var count = document.getElementById('filter-count');
        var empty = document.getElementById('work-empty');

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                var year = button.getAttribute('data-year');
                var shown = 0;

                buttons.forEach(function (other) {
                    other.classList.toggle('active', other === button);
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });

                items.forEach(function (item) {
                    var match = year === 'all' || item.getAttribute('data-year') === year;
                    item.hidden = !match;
                    if (match) { shown++; }
                });

                if (count) {
                    count.textContent = year === 'all'
                        ? 'Showing all ' + shown + ' projects.'
                        : 'Showing ' + shown + ' project(s) from ' + year + '.';
                }
                if (empty) { empty.hidden = shown !== 0; }
            });
        });
    }

    // Reveal on scroll, skipped entirely when the visitor prefers reduced motion.
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var revealables = document.querySelectorAll('.reveal');

    if (reduce || !('IntersectionObserver' in window)) {
        revealables.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealables.forEach(function (el) { observer.observe(el); });
})();
