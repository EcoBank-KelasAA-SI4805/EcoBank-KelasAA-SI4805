/**
 * EcoNav — navigasi sidebar tanpa reload halaman penuh.
 *
 * Saat menu sidebar diklik, halaman tujuan diambil di latar belakang lalu hanya
 * topbar + konten (.main-area) yang diganti. Sidebar tidak ikut dibangun ulang,
 * sehingga tidak ada kedipan / lompatan scroll saat pindah menu.
 *
 * Aman: bila terjadi apa pun yang tidak terduga (error jaringan, sesi habis,
 * halaman di luar layout admin), browser kembali ke navigasi biasa.
 */
(function () {
    'use strict';

    if (!window.fetch || !window.DOMParser || !history.pushState) return;

    const sidebar = document.getElementById('sidebar');
    const main = document.querySelector('.main-area');
    if (!sidebar || !main) return;

    let controller = null;
    let progressTimer = null;

    /* ---------- Indikator loading tipis di atas ---------- */
    const bar = document.createElement('div');
    bar.className = 'eco-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    function startProgress() {
        clearTimeout(progressTimer);
        progressTimer = setTimeout(function () { bar.classList.add('active'); }, 120);
    }
    function stopProgress() {
        clearTimeout(progressTimer);
        bar.classList.remove('active');
    }

    /* ---------- Utilitas ---------- */
    function sameOrigin(url) {
        return url.origin === location.origin;
    }

    function headKey(el) {
        if (el.tagName === 'LINK') return 'L:' + el.getAttribute('href');
        return 'S:' + el.textContent.trim();
    }

    // CSS khusus halaman (dari @stack('styles')) — tambahkan yang baru, tunggu termuat.
    function syncHeadStyles(newDoc) {
        const selector = 'link[rel="stylesheet"], style';
        const current = Array.from(document.head.querySelectorAll(selector));
        const incoming = Array.from(newDoc.head.querySelectorAll(selector));
        const currentKeys = new Set(current.map(headKey));
        const incomingKeys = new Set(incoming.map(headKey));
        const loads = [];

        incoming.forEach(function (el) {
            if (currentKeys.has(headKey(el))) return;
            const clone = document.importNode(el, true);
            clone.setAttribute('data-eco-page', '');
            if (clone.tagName === 'LINK') {
                loads.push(new Promise(function (resolve) {
                    clone.addEventListener('load', resolve);
                    clone.addEventListener('error', resolve);
                    setTimeout(resolve, 3000);
                }));
            }
            document.head.appendChild(clone);
        });

        // Hapus style milik halaman sebelumnya yang tidak dipakai halaman baru
        // (dilakukan setelah konten baru tampil, lihat fungsi swap()).
        const stale = current.filter(function (el) { return !incomingKeys.has(headKey(el)); });
        return Promise.all(loads).then(function () { return stale; });
    }

    // Jalankan <script> di dalam container, berurutan, dengan handler DOMContentLoaded/load
    // milik halaman baru langsung dipanggil (bukan menunggu event yang tidak akan terjadi lagi).
    function runScripts(containers) {
        const pending = [];
        const origDoc = document.addEventListener;
        const origWin = window.addEventListener;
        function patched(orig) {
            return function (type, fn, opts) {
                if (type === 'DOMContentLoaded' || type === 'load') {
                    pending.push(fn);
                    return;
                }
                return orig.call(this, type, fn, opts);
            };
        }
        document.addEventListener = patched(origDoc);
        window.addEventListener = patched(origWin);

        const scripts = [];
        containers.forEach(function (c) {
            if (c) scripts.push.apply(scripts, c.querySelectorAll('script'));
        });

        let chain = Promise.resolve();
        scripts.forEach(function (old) {
            chain = chain.then(function () {
                const src = old.getAttribute('src');
                // Pustaka besar yang sudah dimuat tidak perlu dieksekusi ulang.
                if (src && /chart(\.umd)?(\.min)?\.js/i.test(src) && window.Chart) {
                    old.remove();
                    return;
                }
                return new Promise(function (resolve) {
                    const s = document.createElement('script');
                    Array.from(old.attributes).forEach(function (a) {
                        if (a.name !== 'defer' && a.name !== 'async') s.setAttribute(a.name, a.value);
                    });
                    if (src) {
                        s.async = false;
                        s.onload = s.onerror = resolve;
                    } else {
                        s.textContent = old.textContent;
                    }
                    old.parentNode.replaceChild(s, old);
                    if (!src) resolve();
                });
            });
        });

        return chain.then(function () {
            document.addEventListener = origDoc;
            window.addEventListener = origWin;
            const evt = new Event('DOMContentLoaded');
            pending.forEach(function (fn) {
                try {
                    if (typeof fn === 'function') fn.call(document, evt);
                    else if (fn && typeof fn.handleEvent === 'function') fn.handleEvent(evt);
                } catch (err) {
                    console.error(err);
                }
            });
        }, function (err) {
            document.addEventListener = origDoc;
            window.addEventListener = origWin;
            throw err;
        });
    }

    function syncSidebarActive(newDoc) {
        const activeHrefs = new Set(
            Array.from(newDoc.querySelectorAll('#sidebar .side-nav a.active')).map(function (a) {
                return a.getAttribute('href');
            })
        );
        // Pindahkan pill aktif secara instan (tanpa transisi warna) supaya tidak terlihat berkedip.
        sidebar.classList.add('eco-no-transition');
        sidebar.querySelectorAll('.side-nav a').forEach(function (a) {
            const on = activeHrefs.has(a.getAttribute('href'));
            a.classList.toggle('active', on);
            if (on) a.setAttribute('aria-current', 'page');
            else a.removeAttribute('aria-current');
        });
        requestAnimationFrame(function () {
            requestAnimationFrame(function () { sidebar.classList.remove('eco-no-transition'); });
        });
    }

    function swap(newDoc, url, push) {
        const newMain = newDoc.querySelector('.main-area');
        const newScripts = newDoc.getElementById('eco-page-scripts');
        const curScripts = document.getElementById('eco-page-scripts');

        return syncHeadStyles(newDoc).then(function (staleStyles) {
            document.title = newDoc.title;
            const desc = newDoc.querySelector('meta[name="description"]');
            const curDesc = document.querySelector('meta[name="description"]');
            if (desc && curDesc) curDesc.setAttribute('content', desc.getAttribute('content'));

            if (push) history.pushState({ eco: true }, '', url);

            main.innerHTML = newMain.innerHTML;
            if (curScripts) curScripts.innerHTML = newScripts ? newScripts.innerHTML : '';
            syncSidebarActive(newDoc);
            document.body.classList.remove('sidebar-open');
            window.scrollTo(0, 0);

            staleStyles.forEach(function (el) {
                if (el.hasAttribute('data-eco-page') || el.closest('head')) {
                    // Jangan hapus CSS/font milik layout utama.
                    const href = el.getAttribute('href') || '';
                    if (/\/css\/(ecobank|fonts)\.css/.test(href)) return;
                    el.remove();
                }
            });

            if (typeof window.ecoInitPage === 'function') window.ecoInitPage();
            return runScripts([main, curScripts]);
        }).then(function () {
            const focusTarget = main.querySelector('h1');
            if (focusTarget) {
                focusTarget.setAttribute('tabindex', '-1');
                focusTarget.focus({ preventScroll: true });
            }
        });
    }

    function visit(url, push) {
        if (controller) controller.abort();
        controller = new AbortController();
        startProgress();

        return fetch(url.href, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'EcoNav', Accept: 'text/html' },
            signal: controller.signal,
        }).then(function (res) {
            const type = res.headers.get('content-type') || '';
            const finalUrl = new URL(res.url);
            if (!res.ok || type.indexOf('text/html') === -1 || finalUrl.pathname !== url.pathname) {
                throw new Error('fallback');
            }
            return res.text();
        }).then(function (html) {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            if (!doc.querySelector('.main-area') || !doc.getElementById('sidebar')) {
                throw new Error('fallback');
            }
            return swap(doc, url.href, push);
        }).then(stopProgress, function (err) {
            stopProgress();
            if (err && err.name === 'AbortError') return;
            location.href = url.href; // navigasi biasa sebagai cadangan
        });
    }

    /* ---------- Klik menu sidebar ---------- */
    sidebar.addEventListener('click', function (e) {
        const a = e.target.closest('a[href]');
        if (!a || !sidebar.contains(a)) return;
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.dataset.ecoReload !== undefined) return;

        const url = new URL(a.href, location.href);
        if (!sameOrigin(url)) return;

        e.preventDefault();
        if (url.href === location.href) {
            window.scrollTo(0, 0);
            return;
        }
        visit(url, true);
    });

    /* ---------- Tombol back / forward ---------- */
    history.replaceState({ eco: true }, '', location.href);
    window.addEventListener('popstate', function (e) {
        if (!e.state || !e.state.eco) return;
        visit(new URL(location.href), false);
    });
})();
