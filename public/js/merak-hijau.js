(function () {
    var doc = document, body = doc.body;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);

    /* Pecah judul menjadi huruf agar bisa muncul satu per satu */
    doc.querySelectorAll('[data-split]').forEach(function (el) {
        var text = el.textContent.trim(), n = 0;
        el.setAttribute('aria-label', text);
        el.textContent = '';
        text.split(/\s+/).forEach(function (word, wi, arr) {
            var w = doc.createElement('span');
            w.className = 'w'; w.setAttribute('aria-hidden', 'true');
            Array.from(word).forEach(function (ch) {
                var c = doc.createElement('span');
                c.className = 'c'; c.style.setProperty('--i', n++); c.textContent = ch;
                w.appendChild(c);
            });
            el.appendChild(w);
            if (wi < arr.length - 1) el.appendChild(doc.createTextNode(' '));
        });
        el.setAttribute('data-r', 'split');
    });
    doc.querySelectorAll('[data-stagger]').forEach(function (g) {
        Array.prototype.forEach.call(g.children, function (c, i) {
            c.style.setProperty('--d', (i * 0.4) + 's');
            if (!c.getAttribute('data-r')) c.setAttribute('data-r', 'wipe');
        });
    });

    /* Observer: tiap elemen "masuk" saat terlihat di layar */
    function watch(selector, threshold, margin) {
        var els = doc.querySelectorAll(selector);
        if (reduce || !('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { threshold: threshold, rootMargin: margin });
        els.forEach(function (e) { io.observe(e); });
    }
    watch('[data-r]', 0.2, '0px 0px -8% 0px');
    watch('.deco', 0.1, '0px 0px -4% 0px');

    /* Parallax, garis waktu, dan hero yang memudar saat digulir */
    var pars = Array.prototype.map.call(doc.querySelectorAll('[data-par]'), function (el) {
        return { el: el, k: parseFloat(el.getAttribute('data-par')) || 0, sec: el.closest('section') };
    });
    var heroG = Array.prototype.slice.call(doc.querySelectorAll('[data-hg]'));
    var hero = doc.getElementById('home'), tl = doc.querySelector('.tl'), ticking = false;
    function update() {
        ticking = false;
        var vh = window.innerHeight, y = window.scrollY;
        if (!reduce) {
            pars.forEach(function (p) {
                var r = p.sec.getBoundingClientRect();
                if (r.bottom < -300 || r.top > vh + 300) return;
                p.el.style.setProperty('--py', (-(r.top + r.height / 2 - vh / 2) * p.k).toFixed(1) + 'px');
            });
            if (hero && y < hero.offsetHeight * 1.2) {
                heroG.forEach(function (g) { g.style.setProperty('--py', (y * parseFloat(g.getAttribute('data-hg'))).toFixed(1) + 'px'); });
                hero.style.setProperty('--fade', Math.max(0, 1 - y / (hero.offsetHeight * 0.55)).toFixed(3));
            }
        }
        if (tl) {
            var r2 = tl.getBoundingClientRect();
            tl.style.setProperty('--p', Math.min(1, Math.max(0, (vh * 0.65 - r2.top) / r2.height)).toFixed(3));
        }
    }
    function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);

    /* Penanda bagian aktif di dock */
    var links = Array.prototype.slice.call(doc.querySelectorAll('.dock a'));
    if ('IntersectionObserver' in window) {
        var nio = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (e.isIntersecting) links.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        links.forEach(function (a) { var s = doc.querySelector(a.getAttribute('href')); if (s) nio.observe(s); });
    }

    /* Musik */
    var audio = doc.getElementById('bg-music'), ab = doc.getElementById('audio-control');
    function setPlay(on) { ab.classList.toggle('on', on); ab.setAttribute('aria-pressed', on ? 'true' : 'false'); }
    ab.addEventListener('click', function () {
        if (audio.paused) { audio.play().then(function () { setPlay(true); }).catch(function () {}); }
        else { audio.pause(); setPlay(false); }
    });

    /* Membuka sampul */
    var cover = doc.getElementById('cover'), opened = false;
    function openInvitation(instant) {
        if (opened) return; opened = true;
        if (instant) {
            cover.remove(); body.classList.remove('locked'); body.classList.add('is-open');
            var r = doc.getElementById('rsvp'); if (r) r.scrollIntoView();
            return;
        }
        cover.classList.add('leaving');
        audio.play().then(function () { setPlay(true); }).catch(function () {});
        setTimeout(function () { body.classList.add('is-open'); cover.classList.add('open'); }, 1000);
        setTimeout(function () { cover.remove(); body.classList.remove('locked'); onScroll(); }, 3800);
    }
    doc.getElementById('btn-open').addEventListener('click', function () { openInvitation(false); });
    if (body.hasAttribute('data-skip')) openInvitation(true);

    /* Bagikan */
    var share = doc.getElementById('btn-share');
    if (share) share.addEventListener('click', function () {
        var data = { title: document.title, text: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.', url: location.href };
        if (navigator.share) { navigator.share(data).catch(function () {}); }
        else if (navigator.clipboard) { navigator.clipboard.writeText(location.href).then(function () { share.lastChild.textContent = ' Tautan tersalin'; }); }
    });

    /* Salin nomor rekening */
    doc.querySelectorAll('[data-copy]').forEach(function (b) {
        b.addEventListener('click', function () {
            var label = b.querySelector('span'), old = label.textContent;
            function done() { label.textContent = 'Tersalin'; setTimeout(function () { label.textContent = old; }, 2200); }
            if (navigator.clipboard) navigator.clipboard.writeText(b.getAttribute('data-copy')).then(done);
            else {
                var t = doc.createElement('textarea'); t.value = b.getAttribute('data-copy'); doc.body.appendChild(t); t.select();
                try { doc.execCommand('copy'); done(); } catch (e) {} t.remove();
            }
        });
    });

    /* Jumlah tamu */
    doc.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = doc.getElementById('f-pax');
            input.value = Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(b.getAttribute('data-step'), 10));
        });
    });

    /* Pratinjau galeri */
    var shots = Array.prototype.slice.call(doc.querySelectorAll('.shot')), lb = doc.querySelector('.lb');
    if (lb && shots.length) {
        var lbImg = lb.querySelector('img'), cur = 0;
        var show = function (i) { cur = (i + shots.length) % shots.length; lbImg.src = shots[cur].getAttribute('data-full'); };
        shots.forEach(function (s, i) { s.addEventListener('click', function () { show(i); lb.classList.add('on'); }); });
        lb.addEventListener('click', function (e) {
            if (e.target.closest('[data-prev]')) show(cur - 1);
            else if (e.target.closest('[data-next]')) show(cur + 1);
            else if (e.target === lb || e.target.closest('[data-close]')) lb.classList.remove('on');
        });
        doc.addEventListener('keydown', function (e) {
            if (!lb.classList.contains('on')) return;
            if (e.key === 'Escape') lb.classList.remove('on');
            if (e.key === 'ArrowLeft') show(cur - 1);
            if (e.key === 'ArrowRight') show(cur + 1);
        });
    }

    update();
})();
