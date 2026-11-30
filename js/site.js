// aipbx.bid — menu, language list, screenshot tabs and copy buttons.
(function () {
    var nav = document.getElementById('sxNav');
    var burger = document.getElementById('sxBurger');
    if (nav && burger) {
        burger.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        // Closing on a link: the home page links are anchors on the same page.
        document.querySelectorAll('#sxMobile a').forEach(function (a) {
            a.addEventListener('click', function () { nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); });
        });
    }

    var lang = document.getElementById('sxLang');
    if (lang) {
        lang.querySelector('button').addEventListener('click', function (e) { e.stopPropagation(); lang.classList.toggle('open'); });
        document.addEventListener('click', function () { lang.classList.remove('open'); });
    }

    var menus = document.querySelectorAll('.sx-res');
    menus.forEach(function (menu) {
        menu.querySelector('button').addEventListener('click', function (e) {
            e.stopPropagation();
            menus.forEach(function (m) { if (m !== menu) { m.classList.remove('open'); } });
            menu.classList.toggle('open');
        });
    });
    document.addEventListener('click', function () { menus.forEach(function (m) { m.classList.remove('open'); }); });

    document.querySelectorAll('[data-shot-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var id = tab.getAttribute('data-shot-tab');
            document.querySelectorAll('[data-shot-tab]').forEach(function (t) { t.classList.toggle('active', t === tab); t.setAttribute('aria-selected', t === tab ? 'true' : 'false'); });
            document.querySelectorAll('.sx-shot').forEach(function (s) { s.classList.toggle('active', s.id === id); });
        });
    });

    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');
            var done = function () { var o = btn.textContent; btn.textContent = '✓'; setTimeout(function () { btn.textContent = o; }, 1800); };
            if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); }
        });
    });
})();

// The home-page hero leaves its first feature visible without JavaScript.
(function () {
    var carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) { return; }
    var slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
    var choices = Array.from(carousel.querySelectorAll('[data-hero-select]'));
    var controls = carousel.querySelector('[data-hero-controls]');
    var toggle = carousel.querySelector('[data-hero-toggle]');
    var motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var current = 0;
    var playing = !motion.matches;
    var hovering = false;
    var inView = true;
    var timer;

    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach(function (slide, i) {
            slide.hidden = i !== current;
            choices[i].setAttribute('aria-pressed', String(i === current));
        });
    }

    function schedule() {
        window.clearTimeout(timer);
        if (playing && inView && !hovering && !document.hidden && !carousel.contains(document.activeElement)) {
            timer = window.setTimeout(function () {
                show(current + 1);
                schedule();
            }, 7000);
        }
    }

    function setPlaying(value) {
        playing = value;
        toggle.setAttribute('aria-label', playing ? toggle.dataset.pause : toggle.dataset.play);
        toggle.title = toggle.getAttribute('aria-label');
        toggle.firstElementChild.textContent = playing ? 'Ⅱ' : '▶';
        schedule();
    }

    choices.forEach(function (button, index) {
        button.addEventListener('click', function () { setPlaying(false); show(index); });
    });
    carousel.querySelectorAll('[data-hero-step]').forEach(function (button) {
        button.addEventListener('click', function () { setPlaying(false); show(current + Number(button.dataset.heroStep)); });
    });
    toggle.addEventListener('click', function () { setPlaying(!playing); });
    controls.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') { return; }
        event.preventDefault();
        setPlaying(false);
        show(current + (event.key === 'ArrowLeft' ? -1 : 1));
        choices[current].focus();
    });
    carousel.addEventListener('pointerenter', function (event) {
        if (event.pointerType === 'mouse') { hovering = true; schedule(); }
    });
    carousel.addEventListener('pointerleave', function () { hovering = false; schedule(); });
    carousel.addEventListener('focusin', schedule);
    carousel.addEventListener('focusout', function () { window.setTimeout(schedule, 0); });
    document.addEventListener('visibilitychange', schedule);
    motion.addEventListener('change', function () { if (motion.matches) { setPlaying(false); } });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            inView = entries[0].isIntersecting;
            schedule();
        }).observe(carousel);
    }
    carousel.setAttribute('data-hero-ready', '');
    controls.hidden = false;
    setPlaying(playing);
})();

// Videos: load the YouTube player only after a click (no third-party request before).
(function () {
    document.querySelectorAll('.sx-video[data-yt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-yt'), hl = btn.getAttribute('data-lang') || 'en';
            var f = document.createElement('iframe');
            f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0&cc_load_policy=1&hl=' + encodeURIComponent(hl);
            f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            f.allowFullscreen = true;
            f.title = btn.getAttribute('aria-label') || 'Video';
            var box = document.createElement('div');
            box.className = 'sx-video';
            box.appendChild(f);
            btn.replaceWith(box);
        });
    });
})();
