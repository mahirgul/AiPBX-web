// aipbx.bid — menu, language list, screenshot tabs and copy buttons.
(function () {
    // Keep bookmarks to the former home page sections and the old gallery.
    var oldHome = /^\/(?:tr\/|de\/|az\/)?$/.test(location.pathname);
    var oldFeatures = /^\/(?:tr\/|de\/|az\/)?features$/.test(location.pathname);
    var moved = {'#features': '/features', '#mission': '/about', '#screenshots': '/screenshots'};
    if ((oldHome && typeof moved[location.hash] === 'string') || (oldFeatures && location.hash === '#screenshots')) {
        var prefix = location.pathname.match(/^\/(tr|de|az)\//);
        location.replace((prefix ? '/' + prefix[1] : '') + moved[location.hash] + location.search);
        return;
    }

    var nav = document.getElementById('sxNav');
    if (nav) {
        var buttons = Array.from(nav.querySelectorAll('button[aria-controls]'));
        var openButton = null;
        function panelFor(button) {
            return document.getElementById(button.getAttribute('aria-controls'));
        }
        function closeMenu() {
            if (!openButton) return;
            panelFor(openButton).hidden = true;
            openButton.setAttribute('aria-expanded', 'false');
            openButton = null;
        }
        function insideMenu(target) {
            return openButton && (openButton.contains(target) || panelFor(openButton).contains(target));
        }
        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                var wasOpen = openButton === button;
                closeMenu();
                if (wasOpen) return;
                openButton = button;
                panelFor(button).hidden = false;
                button.setAttribute('aria-expanded', 'true');
            });
        });
        document.addEventListener('click', function (event) {
            if (!insideMenu(event.target) || event.target.closest('a')) closeMenu();
        });
        document.addEventListener('focusin', function (event) {
            if (!insideMenu(event.target)) closeMenu();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape' || !openButton) return;
            var button = openButton;
            event.preventDefault();
            closeMenu();
            button.focus();
        });
        window.matchMedia('(max-width: 860px)').addEventListener('change', closeMenu);
    }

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
            if (!btn.dataset.copyOrig) { btn.dataset.copyOrig = btn.textContent; }
            var done = function () { btn.textContent = '✓'; clearTimeout(btn._copyTimer); btn._copyTimer = setTimeout(function () { btn.textContent = btn.dataset.copyOrig; }, 1800); };
            if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); }
        });
    });

    var secTabs = document.querySelectorAll('[data-sec-tab]');
    var secPanels = document.querySelectorAll('[data-sec-panel]');
    if (secTabs.length && secPanels.length) {
        var activateSec = function (id, updateHash) {
            secTabs.forEach(function (t) {
                var active = t.getAttribute('data-sec-tab') === id;
                t.classList.toggle('active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            secPanels.forEach(function (p) {
                var active = p.getAttribute('data-sec-panel') === id;
                if (active) { p.removeAttribute('hidden'); } else { p.setAttribute('hidden', ''); }
            });
            if (updateHash && window.history && window.history.replaceState) {
                window.history.replaceState(null, '', '#' + id);
            }
        };
        var activateSecFromHash = function () {
            var hash = (window.location.hash || '').replace(/^#/, '');
            if (!hash) { return; }
            var target = document.getElementById(hash);
            if (!target) { return; }
            var panel = target.closest ? target.closest('[data-sec-panel]') : null;
            if (panel) {
                activateSec(panel.getAttribute('data-sec-panel'), false);
                if (typeof target.scrollIntoView === 'function') { target.scrollIntoView(); }
            }
        };
        secTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activateSec(tab.getAttribute('data-sec-tab'), true);
            });
        });
        document.querySelectorAll('[data-sec-jump]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-sec-jump');
                activateSec(id, true);
                var panel = document.getElementById('panel-' + id);
                if (panel && typeof panel.scrollIntoView === 'function') { panel.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
        });
        activateSecFromHash();
        window.addEventListener('hashchange', activateSecFromHash);
    }
})();

// The home-page hero leaves its first feature visible without JavaScript.
(function () {
    var carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) { return; }
    var slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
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

    carousel.querySelectorAll('[data-hero-step]').forEach(function (button) {
        button.addEventListener('click', function () { setPlaying(false); show(current + Number(button.dataset.heroStep)); });
    });
    toggle.addEventListener('click', function () { setPlaying(!playing); });
    controls.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') { return; }
        event.preventDefault();
        setPlaying(false);
        show(current + (event.key === 'ArrowLeft' ? -1 : 1));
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

// Non-intrusive locale suggestion banner on default English pages when browser prefers TR/DE/AZ.
// Replaces server-side Accept-Language 302 redirects so crawlers and users always get clean 200 OK.
(function () {
    var host = document.getElementById('sxLangHint');
    if (!host || document.documentElement.lang !== 'en') { return; }
    try {
        if (localStorage.getItem('aipbx_lang_hint_dismissed') === '1') { return; }
    } catch (e) {}
    var langs = navigator.languages && navigator.languages.length ? navigator.languages : [navigator.language || ''];
    var preferred = '';
    for (var i = 0; i < langs.length; i++) {
        var code = String(langs[i] || '').toLowerCase().slice(0, 2);
        if (code === 'en') { return; }
        if (code === 'tr' || code === 'de' || code === 'az') { preferred = code; break; }
    }
    if (!preferred) { return; }
    var alt = document.querySelector('link[rel="alternate"][hreflang="' + preferred + '"]');
    if (!alt || !alt.href || alt.href === window.location.href) { return; }
    var copy = {
        tr: { msg: 'Bu sayfa Türkçe olarak da mevcut.', cta: 'Türkçe görüntüle →', close: 'Kapat' },
        de: { msg: 'Diese Seite ist auch auf Deutsch verfügbar.', cta: 'Auf Deutsch ansehen →', close: 'Schließen' },
        az: { msg: 'Bu səhifə Azərbaycan dilində də mövcuddur.', cta: 'Azərbaycanca bax →', close: 'Bağla' }
    }[preferred];
    var inner = document.createElement('div');
    inner.className = 'sx-lang-hint-in';
    var span = document.createElement('span');
    span.textContent = copy.msg;
    var link = document.createElement('a');
    link.href = alt.href + window.location.hash;
    link.className = 'sx-lang-hint-cta';
    link.textContent = copy.cta;
    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'sx-lang-hint-close';
    closeBtn.setAttribute('aria-label', copy.close);
    closeBtn.textContent = '×';
    closeBtn.addEventListener('click', function () {
        host.hidden = true;
        try { localStorage.setItem('aipbx_lang_hint_dismissed', '1'); } catch (e) {}
    });
    inner.appendChild(span);
    inner.appendChild(link);
    inner.appendChild(closeBtn);
    host.appendChild(inner);
    host.hidden = false;
})();
