// YummyTummyBelly Healthy — progressive enhancement, no dependencies.
(function () {
    'use strict';

    var doc = document.documentElement;
    var motionOk = doc.classList.contains('js-motion');

    // ---- Mobile navigation -------------------------------------------------
    var toggle = document.querySelector('[data-nav-toggle]');
    var nav = document.getElementById('site-nav');
    function setNav(open) {
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.querySelector('[data-icon-open]').hidden = open;
        toggle.querySelector('[data-icon-close]').hidden = !open;
    }
    if (toggle && nav) {
        toggle.addEventListener('click', function () { setNav(!nav.classList.contains('is-open')); });
        nav.addEventListener('click', function (e) { if (e.target.closest('a')) { setNav(false); } });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('is-open')) { setNav(false); toggle.focus(); }
        });
        window.matchMedia('(min-width: 1061px)').addEventListener('change', function (m) { if (m.matches) { setNav(false); } });
    }

    // ---- Navbar contact chooser (<details>): close on outside click or Escape ----
    var contact = document.querySelector('[data-nav-contact]');
    if (contact) {
        document.addEventListener('click', function (e) { if (contact.open && !contact.contains(e.target)) { contact.open = false; } });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && contact.open) { contact.open = false; contact.querySelector('summary').focus(); }
        });
    }

    // ---- Header state + scroll progress (one rAF-throttled listener) -------
    var header = document.querySelector('.site-header');
    var ticking = false;
    function onScroll() {
        var y = window.scrollY;
        if (header) {
            header.classList.toggle('is-scrolled', y > 8);
            var max = doc.scrollHeight - window.innerHeight;
            header.style.setProperty('--progress', max > 0 ? Math.min(y / max, 1).toFixed(4) : 0);
        }
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
    }, { passive: true });
    onScroll();

    // ---- Scroll reveal with stagger ----------------------------------------
    // Shared blocks animate without per-view markup; above-the-fold heroes animate on load instead.
    document.querySelectorAll('.package-grid, .menu-grid, .grid-3, .grid-2, .gallery-grid, .why-grid, .benefit-grid').forEach(function (g) {
        if (!g.closest('[data-stagger]') && !g.hasAttribute('data-stagger')) { g.setAttribute('data-stagger', g.classList.contains('gallery-grid') ? 'zoom' : ''); }
    });
    document.querySelectorAll('.section .section-head, .detail__box, .contact-card, .compare-wrap, .cta-band, .timeline, .split > *, .empty-state').forEach(function (el) {
        if (!el.closest('[data-reveal], [data-stagger], .hero, .page-hero') && !el.hasAttribute('data-reveal')) { el.setAttribute('data-reveal', ''); }
    });
    document.querySelectorAll('[data-stagger]').forEach(function (group) {
        Array.prototype.forEach.call(group.children, function (child, i) {
            if (!child.hasAttribute('data-reveal')) { child.setAttribute('data-reveal', group.getAttribute('data-stagger') || ''); }
            child.style.setProperty('--d', i % 8);
        });
    });
    var revealables = document.querySelectorAll('[data-reveal]');
    if (motionOk && 'IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { entry.target.classList.add('is-visible'); revealObserver.unobserve(entry.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        revealables.forEach(function (el) { revealObserver.observe(el); });
    } else {
        revealables.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // ---- Scrollspy: highlight nav items whose section is on screen ----------
    var spyLinks = Array.prototype.filter.call(document.querySelectorAll('[data-spy]'), function (a) {
        return document.getElementById(a.getAttribute('data-spy'));
    });
    if (spyLinks.length && 'IntersectionObserver' in window) {
        var current = null;
        var spyObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { current = entry.target.id; }
                else if (current === entry.target.id) { current = null; }
            });
            spyLinks.forEach(function (a) { a.classList.toggle('is-spy', a.getAttribute('data-spy') === current); });
        }, { rootMargin: '-45% 0px -50% 0px' });
        spyLinks.forEach(function (a) { spyObserver.observe(document.getElementById(a.getAttribute('data-spy'))); });
    }

    // ---- Carousel (testimonials) -------------------------------------------
    document.querySelectorAll('[data-carousel]').forEach(function (root) {
        var track = root.querySelector('[data-carousel-track]');
        var prev = root.querySelector('[data-carousel-prev]');
        var next = root.querySelector('[data-carousel-next]');
        if (!track || !prev || !next) { return; }
        function step() { var item = track.firstElementChild; return item ? item.getBoundingClientRect().width + 20 : track.clientWidth; }
        function update() {
            var max = track.scrollWidth - track.clientWidth - 2;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max;
            root.classList.toggle('is-static', max <= 0);
        }
        prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: motionOk ? 'smooth' : 'auto' }); });
        next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: motionOk ? 'smooth' : 'auto' }); });
        track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
        window.addEventListener('resize', update);
        update();
    });

    // ---- Lightbox with previous/next within the same group ------------------
    var dialog = document.getElementById('lightbox');
    if (dialog && typeof dialog.showModal === 'function') {
        var img = dialog.querySelector('img');
        var caption = dialog.querySelector('figcaption');
        var prevBtn = dialog.querySelector('[data-lightbox-prev]');
        var nextBtn = dialog.querySelector('[data-lightbox-next]');
        var items = [];
        var index = 0;
        function show(i) {
            index = (i + items.length) % items.length;
            var t = items[index];
            img.src = t.getAttribute('data-lightbox');
            img.alt = t.getAttribute('data-caption') || '';
            caption.textContent = t.getAttribute('data-caption') || '';
            prevBtn.hidden = nextBtn.hidden = items.length < 2;
        }
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-lightbox]');
            if (!trigger) { return; }
            e.preventDefault();
            var group = trigger.getAttribute('data-lightbox-group');
            items = group ? Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-group="' + group + '"]')) : [trigger];
            show(Math.max(items.indexOf(trigger), 0));
            dialog.showModal();
        });
        prevBtn.addEventListener('click', function () { show(index - 1); });
        nextBtn.addEventListener('click', function () { show(index + 1); });
        dialog.addEventListener('keydown', function (e) {
            if (items.length < 2) { return; }
            if (e.key === 'ArrowLeft') { show(index - 1); }
            if (e.key === 'ArrowRight') { show(index + 1); }
        });
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog || e.target.closest('[data-lightbox-close]')) { dialog.close(); }
        });
        dialog.addEventListener('close', function () { img.removeAttribute('src'); });
    }

    // ---- FAQ: keep only one item open per list ------------------------------
    document.querySelectorAll('[data-accordion]').forEach(function (list) {
        list.addEventListener('toggle', function (e) {
            if (!e.target.open) { return; }
            list.querySelectorAll('details[open]').forEach(function (d) { if (d !== e.target) { d.open = false; } });
        }, true);
    });
})();
