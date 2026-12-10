// QuickPOS landing page interactions
(function () {
    'use strict';

    var header = document.querySelector('.site-header');
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('primary-nav');

    // Mobile menu toggle
    function setMenu(open) {
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        nav.classList.toggle('is-open', open);
    }

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });

        // Close the menu after picking a link
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setMenu(false); });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { setMenu(false); }
        });
    }

    // Header shadow on scroll
    function onScroll() {
        if (header) { header.classList.toggle('is-scrolled', window.scrollY > 8); }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Highlight the nav link of the section in view
    var links = document.querySelectorAll('.primary-nav ul a');
    if ('IntersectionObserver' in window && links.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) { return; }
                links.forEach(function (link) {
                    link.classList.toggle('is-active', link.getAttribute('href') === '#' + entry.target.id);
                });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });

        ['features', 'pricing', 'contact'].forEach(function (id) {
            var section = document.getElementById(id);
            if (section) { observer.observe(section); }
        });
    }

    // Pricing CTA: prefill the contact message with the chosen plan
    var message = document.getElementById('message');
    document.querySelectorAll('[data-plan]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (message && message.value.trim() === '') {
                message.value = "Hi, I'm interested in the QuickPOS " + button.getAttribute('data-plan') + ' plan.';
            }
        });
    });
})();
