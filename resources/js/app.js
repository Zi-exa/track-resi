/* ReturnTrack redesign — interaksi (ported dari prototype, guarded per halaman) */
(function () {
    'use strict';
    const $ = (s, c) => (c || document).querySelector(s);
    const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));

    /* ---------- Toast ---------- */
    function toast(title, msg, type) {
        type = type || 'success';
        const box = $('#toastbox');
        if (!box) return;
        const glyph = type === 'warning' || type === 'error' ? 'alert-circle' : type === 'info' ? 'info' : 'check-circle';
        const t = document.createElement('div');
        t.className = 'toast ' + (type === 'success' ? '' : type === 'error' ? 'alert' : type);
        t.innerHTML = '<div class="toast-inner"><svg class="icon icon-18 toast-icon" aria-hidden="true"><use href="#i-'
            + glyph + '"/></svg><div><strong></strong><span></span></div></div>';
        t.querySelector('strong').textContent = title;
        t.querySelector('span').textContent = msg;
        box.appendChild(t);
        requestAnimationFrame(() => t.classList.add('show'));
        setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 400); }, 3200);
    }
    window.rtToast = toast;

    // Flash message Laravel -> toast
    const flash = $('#flash-data');
    if (flash) {
        [['success', 'Berhasil'], ['warning', 'Perhatian'], ['error', 'Gagal'], ['info', 'Info']].forEach(([k, label]) => {
            const v = flash.dataset[k];
            if (v) toast(label, v, k);
        });
    }

    /* ---------- Jam live ---------- */
    const clock = $('#clock');
    if (clock) {
        const tick = () => { clock.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false }); };
        tick();
        setInterval(tick, 1000);
    }

    /* ---------- Sidebar mobile ---------- */
    const menuBtn = $('#menuBtn'), sidebar = $('#sidebar');
    if (menuBtn && sidebar) menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));

    /* ---------- Count-up ---------- */
    function countUp(nodes) {
        nodes.forEach(n => {
            const end = parseFloat(String(n.dataset.target || '0').replace(/[^\d.]/g, '')) || 0;
            const begin = performance.now();
            function f(t) {
                const p = Math.min(1, (t - begin) / 900);
                n.textContent = Math.floor(end * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(f);
            }
            requestAnimationFrame(f);
        });
    }
    const counters = $$('.count');
    if (counters.length) countUp(counters);

    /* ---------- Reveal on scroll ---------- */
    const reveals = $$('.reveal');
    if (reveals.length && 'IntersectionObserver' in window) {
        const o = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); o.unobserve(e.target); } }), { threshold: 0.08 });
        reveals.forEach(x => o.observe(x));
    } else {
        reveals.forEach(x => x.classList.add('visible'));
    }

    /* ---------- Salin resi (delegasi: tetap hidup sesudah baris tabel ditukar) ---------- */
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-copy]');
        if (!btn) return;
        const v = btn.dataset.copy;
        if (navigator.clipboard) navigator.clipboard.writeText(v).catch(() => {});
        toast('Resi disalin', v);
    });

    /* ---------- Drawer detail (Data Retur) ---------- */
    const drawerWrap = $('#drawerWrap');
    const drawerTimeline = $('#drawerTimeline');
    const STEP_DEFS = [
        { title: 'Retur dibuat', desc: 'Permintaan diterima dari TikTok Shop' },
        { title: 'Dikirim kurir', desc: 'Paket dijemput dan mulai bergerak' },
        { title: 'Tiba di gudang', desc: 'Menunggu konfirmasi staf penerimaan' },
        { title: 'Diperiksa', desc: 'Kondisi dan kelengkapan produk' },
        { title: 'Selesai', desc: 'Retur ditutup dan tercatat' },
    ];
    const STEP_STATE = {
        sudah_diterima: ['done', 'done', 'done', 'done', 'done'],
        selesai_tanpa_retur_fisik: ['done', 'done', 'done', 'done', 'done'],
        belum_diterima: ['done', 'done', 'current', 'todo', 'todo'],
        terlambat: ['done', 'done', 'current', 'todo', 'todo'],
        perlu_dilaporkan: ['done', 'done', 'current', 'todo', 'todo'],
        dalam_investigasi: ['done', 'done', 'current', 'todo', 'todo'],
        perlu_diperiksa: ['done', 'done', 'done', 'current', 'todo'],
        hilang: ['done', 'done', 'current', 'todo', 'done'],
        tidak_dikenali: ['done', 'current', 'todo', 'todo', 'todo'],
    };
    function renderTimeline(status, d) {
        const states = STEP_STATE[status] || STEP_STATE.belum_diterima;
        const dates = [d.returnDate, null, d.receivedAt || d.reportedAt, d.receivedAt, d.receivedAt || null];
        drawerTimeline.innerHTML = STEP_DEFS.map((s, i) => {
            const st = states[i];
            const icon = st === 'done' ? '<svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>'
                : st === 'current' ? '<svg class="icon" aria-hidden="true"><use href="#i-dot"/></svg>' : '';
            const extra = i === 4 && status === 'hilang' ? 'Dinyatakan hilang' : (i === 2 && status === 'selesai_tanpa_retur_fisik' ? 'Tanpa retur fisik' : s.desc);
            return '<li class="' + (st === 'todo' ? '' : st) + '"><i class="tdot">' + icon + '</i><div><strong>'
                + s.title + '</strong><p>' + (dates[i] ? dates[i] + ' · ' : '') + extra + '</p></div></li>';
        }).join('');
    }
    function openDrawer(d) {
        if (!drawerWrap) return;
        $('#drawerResi').textContent = d.resi;
        $('#drawerTitle').textContent = d.product;
        $('#drawerMeta').textContent = d.courier + ' · ' + d.region + (d.sku && d.sku !== '—' ? ' · ' + d.sku : '');
        const s = $('#drawerStatus');
        s.textContent = d.statusLabel;
        s.className = 'statuspill ' + d.pill;
        renderTimeline(d.status, d);
        const form = $('#drawerReceiveForm');
        if (form) {
            form.style.display = d.canReceive ? 'grid' : 'none';
            form.action = d.actionUrl;
        }
        const link = $('#drawerShowLink');
        if (link) link.href = d.showUrl;
        drawerWrap.classList.add('open');
        drawerWrap.setAttribute('aria-hidden', 'false');
    }
    function closeDrawer() {
        if (!drawerWrap) return;
        drawerWrap.classList.remove('open');
        drawerWrap.setAttribute('aria-hidden', 'true');
    }
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-detail]');
        if (!btn) return;
        const row = btn.closest('[data-row]');
        if (!row) return;
        try { openDrawer(JSON.parse(row.dataset.row)); } catch (err) { /* abaikan */ }
    });
    const drawerClose = $('#drawerClose'), drawerScrim = $('#drawerScrim');
    if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
    if (drawerScrim) drawerScrim.addEventListener('click', closeDrawer);

    /* ---------- Data Retur: filter, cari & ganti halaman tanpa muat ulang ---------- */
    const rowsBox = $('#rows'), chipsBox = $('#returnsChips'), pagerBox = $('#returnsPager');
    if (rowsBox && chipsBox) {
        const tableCard = rowsBox.closest('.tablewrap');
        let swapping = false;
        async function swapReturns(url, push = true) {
            if (swapping) return;
            swapping = true;
            if (tableCard) tableCard.classList.add('loading');
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('http ' + res.status);
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const newRows = doc.querySelector('#rows');
                const newChips = doc.querySelector('#returnsChips');
                const newPager = doc.querySelector('#returnsPager');
                if (!newRows || !newChips) throw new Error('markup tidak lengkap');
                rowsBox.innerHTML = newRows.innerHTML;
                chipsBox.innerHTML = newChips.innerHTML;
                chipsBox.classList.remove('open');
                if (pagerBox && newPager) pagerBox.innerHTML = newPager.innerHTML;
                if (push) history.pushState(null, '', url);
            } catch (err) {
                window.location.href = url;
            } finally {
                swapping = false;
                if (tableCard) tableCard.classList.remove('loading');
            }
        }
        document.addEventListener('click', e => {
            const a = e.target.closest('#returnsChips a, #returnsPager a');
            if (!a || !a.href) return;
            e.preventDefault();
            swapReturns(a.href);
        });
        document.addEventListener('click', e => {
            const fb = e.target.closest('#returnsChips .filterbtn');
            if (fb) {
                chipsBox.classList.toggle('open');
                fb.setAttribute('aria-expanded', String(chipsBox.classList.contains('open')));
                return;
            }
            if (!e.target.closest('#returnsChips')) chipsBox.classList.remove('open');
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') chipsBox.classList.remove('open');
        });
        const searchForm = document.querySelector('form.search');
        if (searchForm && $('#returnSearch')) {
            searchForm.addEventListener('submit', e => {
                e.preventDefault();
                const u = new URL(searchForm.action, window.location.origin);
                new FormData(searchForm).forEach((v, k) => { if (v !== '') u.searchParams.set(k, v); });
                swapReturns(u.toString());
            });
        }
        window.addEventListener('popstate', () => swapReturns(window.location.href, false));
    }

    /* ---------- Tombol filter: tampil/sembunyikan panel filter (Perlu Diperiksa & Laporan) ---------- */
    document.addEventListener('click', e => {
        const t = e.target.closest('[data-filter-toggle]');
        if (!t) return;
        const panel = document.getElementById(t.dataset.filterToggle);
        if (!panel) return;
        panel.classList.toggle('is-hidden');
        t.setAttribute('aria-expanded', String(!panel.classList.contains('is-hidden')));
    });

    /* ---------- Scan: overlay animasi lalu submit ---------- */
    const scanForm = $('#scanForm'), scanInput = $('#scanInput'), scanOverlay = $('#scanOverlay'), scanText = $('#scanText');
    if (scanForm && scanInput && scanOverlay) {
        scanForm.addEventListener('submit', e => {
            if (!scanInput.value.trim() || scanForm.dataset.sent === '1') return;
            e.preventDefault();
            scanOverlay.classList.add('open');
            scanText.textContent = 'Mencari nomor resi…';
            setTimeout(() => { scanText.textContent = 'Memverifikasi data paket…'; }, 550);
            setTimeout(() => { scanForm.dataset.sent = '1'; scanForm.submit(); }, 1150);
        });
    }

    /* ---------- Scan: kamera barcode (ZXing dimuat saat tombol ditekan) ---------- */
    const cameraBtn = $('#cameraBtn'), cameraBox = $('#cameraBox'), cameraVideo = $('#cameraVideo'),
        cameraClose = $('#cameraClose'), cameraError = $('#cameraError');
    if (cameraBtn && cameraBox && cameraVideo && scanForm && scanInput) {
        let scanControls = null, scanReader = null, camStarting = false;
        const stopCamera = () => {
            try { scanControls?.stop(); } catch (e) { /* abaikan */ }
            scanControls = null;
            cameraBox.hidden = true;
        };
        if (cameraClose) cameraClose.addEventListener('click', stopCamera);
        window.addEventListener('pagehide', stopCamera);
        cameraBtn.addEventListener('click', async () => {
            if (scanControls) { stopCamera(); return; }
            if (camStarting) return;
            camStarting = true;
            if (cameraError) cameraError.hidden = true;
            try {
                const { BrowserMultiFormatReader } = await import('@zxing/browser');
                scanReader = scanReader || new BrowserMultiFormatReader();
                cameraBox.hidden = false;
                scanControls = await scanReader.decodeFromConstraints(
                    { video: { facingMode: 'environment' } },
                    cameraVideo,
                    (result, err, controls) => {
                        if (!result) return;
                        const text = (result.getText() || '').trim();
                        if (!text) return;
                        try { controls.stop(); } catch (e) { /* abaikan */ }
                        scanControls = null;
                        cameraBox.hidden = true;
                        if (navigator.vibrate) navigator.vibrate(120);
                        scanInput.value = text;
                        scanForm.requestSubmit();
                    }
                );
            } catch (e) {
                cameraBox.hidden = true;
                if (cameraError) {
                    cameraError.textContent = 'Kamera tidak bisa dibuka. Pastikan izin kamera diberikan dan halaman dibuka lewat HTTPS — atau ketik nomor resi secara manual.';
                    cameraError.hidden = false;
                }
            } finally { camStarting = false; }
        });
    }

    /* ---------- Import: progress animasi lalu submit ---------- */
    const importForm = $('#importForm'), fileInput = $('#fileInput'), dropzone = $('#dropzone');
    const progressPanel = $('#progressPanel'), progressFill = $('#progressFill'), progressPct = $('#progressPct'),
        progressText = $('#progressText'), progressFile = $('#progressFile'), fileName = $('#fileName');
    if (dropzone && fileInput) {
        dropzone.addEventListener('click', e => { if (e.target.id !== 'fileBtn') fileInput.click(); });
        const fileBtn = $('#fileBtn');
        if (fileBtn) fileBtn.addEventListener('click', e => { e.stopPropagation(); fileInput.click(); });
        fileInput.addEventListener('change', () => {
            const names = Array.from(fileInput.files).map(f => f.name).join(', ');
            if (fileName) fileName.textContent = names || '';
        });
        ['dragenter', 'dragover'].forEach(ev => dropzone.addEventListener(ev, e => { e.preventDefault(); dropzone.classList.add('drag'); }));
        ['dragleave', 'drop'].forEach(ev => dropzone.addEventListener(ev, e => {
            e.preventDefault(); dropzone.classList.remove('drag');
            if (ev === 'drop' && e.dataTransfer && e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        }));
    }
    if (importForm && progressPanel) {
        importForm.addEventListener('submit', e => {
            if (importForm.dataset.sent === '1') return;
            if (!fileInput || !fileInput.files.length) return; // biarkan validasi browser
            e.preventDefault();
            progressPanel.classList.add('show');
            if (progressFile && fileInput.files[0]) progressFile.textContent = fileInput.files[0].name;
            const steps = [[15, 'Membaca file…'], [38, 'Memetakan kolom…'], [72, 'Validasi baris…'], [100, 'Menyiapkan preview…']];
            steps.forEach((s, i) => setTimeout(() => {
                progressFill.style.width = s[0] + '%';
                progressPct.textContent = s[0] + '%';
                progressText.textContent = s[1];
                if (i === steps.length - 1) setTimeout(() => { importForm.dataset.sent = '1'; importForm.submit(); }, 600);
            }, i * 700));
        });
    }

    /* ---------- Login: toggle password + loading ---------- */
    const togglePass = $('#togglePass'), password = $('#password');
    if (togglePass && password) togglePass.addEventListener('click', () => {
        password.type = password.type === 'password' ? 'text' : 'password';
    });
    const loginForm = $('#loginForm'), loginBtn = $('#loginBtn');
    if (loginForm && loginBtn) loginForm.addEventListener('submit', () => {
        loginBtn.classList.add('loading');
        loginBtn.textContent = 'Memeriksa…';
    });

    /* ---------- Escape menutup drawer ---------- */
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { closeDrawer(); if (sidebar) sidebar.classList.remove('open'); }
    });
})();
