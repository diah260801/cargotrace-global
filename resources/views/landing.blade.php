<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" data-theme="charcoal">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace &bull; Indonesian Export Tracking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root, [data-theme="charcoal"] {
            --bg: #070d1f;
            --surface: #0f1b38;
            --border: #1e325c;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #22d3ee;
            --accent-ink: #071324;
        }
        [data-theme="light"] {
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #cbd5e1;
            --text: #0f172a;
            --muted: #475569;
            --accent: #0284c7;
            --accent-ink: #ffffff;
        }
        [data-theme="teal"] {
            --bg: #042f2e;
            --surface: #0b3b39;
            --border: #115e59;
            --text: #f0fdfa;
            --muted: #99f6e4;
            --accent: #2dd4bf;
            --accent-ink: #042f2e;
        }
        body {
            background-color: var(--bg);
            background-image: radial-gradient(circle at 20% 20%, rgba(34, 211, 238, 0.08), transparent 45%), radial-gradient(circle at 80% 10%, rgba(56, 189, 248, 0.08), transparent 40%);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .card-theme { background-color: var(--surface); border-color: var(--border); }
        .muted-theme { color: var(--muted); }
        .accent-btn { background-color: var(--accent); color: var(--accent-ink); }
        .globe-box {
            position: relative;
            width: min(440px, 88vw);
            aspect-ratio: 1 / 1;
            margin: 0 auto;
        }
        #globe-canvas {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            touch-action: none;
            cursor: grab;
            display: block;
        }
        #globe-canvas.dragging { cursor: grabbing; }
        #globe-labels {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            border-radius: 50%;
        }
        .port-pill {
            position: absolute;
            left: 0;
            top: 0;
            pointer-events: auto;
            cursor: pointer;
            font-size: 11px;
            font-family: ui-monospace, monospace;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(24, 24, 27, 0.86);
            color: #fafafa;
            border: 1px solid var(--accent);
            white-space: nowrap;
            transition: opacity 0.2s;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased">

    <!-- Minimal Navbar -->
    <header class="border-b card-theme px-4 sm:px-6 py-3.5 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg accent-btn font-bold text-sm flex items-center justify-center">CT</span>
                <div>
                    <span class="font-bold text-base tracking-tight block leading-none">CargoTrace</span>
                    <span class="text-[11px] muted-theme" data-i18n="brand_sub">Pelacakan Ekspor Indonesia</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('public.search') }}" class="muted-theme hover:underline" data-i18n="nav_track">Lacak Kiriman</a>
                <a href="#pricing" class="muted-theme hover:underline" data-i18n="nav_pricing">Harga</a>
                <a href="#contact" class="muted-theme hover:underline" data-i18n="nav_contact">Kontak</a>
            </nav>

            <div class="flex items-center gap-2 text-xs">
                <label for="theme-select" class="sr-only">Tema</label>
                <select id="theme-select" aria-label="Pilih Tema" class="px-2.5 py-1.5 rounded-lg border card-theme focus:outline-none cursor-pointer">
                    <option value="charcoal" data-i18n="theme_charcoal">Gelap Arang</option>
                    <option value="light" data-i18n="theme_light">Terang</option>
                    <option value="teal" data-i18n="theme_teal">Hijau Teal</option>
                </select>

                <label for="lang-select" class="sr-only">Bahasa</label>
                <select id="lang-select" aria-label="Pilih Bahasa" class="px-2.5 py-1.5 rounded-lg border card-theme focus:outline-none cursor-pointer">
                    <option value="id">Bahasa Indonesia</option>
                    <option value="en">English</option>
                    <option value="ar">العربية</option>
                </select>

                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg accent-btn font-semibold text-xs hover:opacity-90 transition" data-i18n="nav_login">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <!-- Simple Uncluttered Hero Section + 3D Globe -->
    <main class="flex-1">
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left: Title, Short Description, Reference Search, Login CTA -->
            <div class="lg:col-span-6 space-y-6">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight" data-i18n="hero_title">
                    Pelacakan Ekspor Indonesia yang Jelas dan Terukur
                </h1>

                <p class="text-base muted-theme leading-relaxed max-w-xl" data-i18n="hero_desc">
                    Pantau pengiriman komoditas ekspor laut dan udara dari pelabuhan Indonesia ke tujuan global dalam satu tampilan sederhana.
                </p>

                <!-- Reference Search -->
                <form action="{{ route('public.search') }}" method="GET" class="flex flex-col sm:flex-row gap-2 max-w-lg">
                    <input type="text" name="token" data-i18n-placeholder="track_placeholder" placeholder="Masukkan nomor referensi (contoh: EXP-2026-001)"
                        class="flex-1 px-4 py-2.5 rounded-lg border card-theme text-sm focus:outline-none">
                    <button type="submit" class="px-5 py-2.5 rounded-lg accent-btn font-semibold text-sm hover:opacity-90 transition" data-i18n="track_btn">
                        Lacak
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg accent-btn font-semibold text-sm hover:opacity-90 transition" data-i18n="btn_login_portal">
                        Masuk ke Portal
                    </a>
                    <span class="text-xs muted-theme">
                        <a href="/track/EXP-2026-001" class="underline">EXP-2026-001</a> &bull;
                        <a href="/track/EXP-2026-005" class="underline">EXP-2026-005</a>
                    </span>
                </div>

                <!-- Selected Globe Shipment Card -->
                <div id="globe-info-card" class="p-4 rounded-xl border card-theme space-y-2 text-sm max-w-lg">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold" data-i18n="selected_shipment">Info Pengiriman Terpilih</span>
                        <span class="text-[11px] muted-theme" data-i18n="globe_sim_note">Data simulasi jadwal rute ekspor</span>
                    </div>
                    <div id="globe-info-body" class="grid grid-cols-2 gap-2 text-xs"></div>
                </div>
            </div>

            <!-- Right: Realistic Rotating 3D Globe (Three.js) -->
            <div class="lg:col-span-6 flex flex-col items-center gap-3">
                <div class="globe-box" id="globe-wrap">
                    <canvas id="globe-canvas" aria-label="Bola dunia 3D rute ekspor Indonesia"></canvas>
                    <div id="globe-labels"></div>
                    <div id="globe-loader" class="absolute inset-0 grid place-items-center text-xs muted-theme pointer-events-none" data-i18n="globe_loading">
                        Memuat bola dunia 3D...
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2 text-xs">
                    <button id="btn-toggle-spin" type="button" class="px-3.5 py-1.5 rounded-lg border card-theme hover:opacity-80" data-i18n="globe_spin_pause">
                        Jeda Putar
                    </button>
                    <button id="btn-toggle-anim" type="button" class="px-3.5 py-1.5 rounded-lg border card-theme hover:opacity-80" data-i18n="globe_anim_off">
                        Matikan Animasi
                    </button>
                </div>
            </div>
        </section>

        <!-- Pricing Section (Real Info) -->
        <section id="pricing" class="max-w-6xl mx-auto px-4 sm:px-6 py-12 border-t" style="border-color: var(--border);">
            <div class="mb-6">
                <h2 class="text-2xl font-bold" data-i18n="pricing_title">Paket Layanan</h2>
                <p class="text-sm muted-theme" data-i18n="pricing_sub">Transparan untuk eksportir dan operator logistik.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div class="p-6 rounded-xl border card-theme space-y-2">
                    <h3 class="font-bold text-base" data-i18n="plan_basic">Eksportir Dasar</h3>
                    <div class="text-2xl font-bold price-num" data-idr="0">Rp 0</div>
                    <p class="text-xs muted-theme">Pelacakan referensi publik hingga 10 pengiriman/bulan &amp; ekspor CSV.</p>
                </div>
                <div class="p-6 rounded-xl border card-theme space-y-2" style="border-color: var(--accent);">
                    <h3 class="font-bold text-base" data-i18n="plan_pro">Operasional Bisnis</h3>
                    <div class="text-2xl font-bold price-num" data-idr="750000">Rp 750.000</div>
                    <p class="text-xs muted-theme">Hingga 250 pengiriman/bulan, notifikasi keterlambatan, dan dokumen B/L.</p>
                </div>
                <div class="p-6 rounded-xl border card-theme space-y-2">
                    <h3 class="font-bold text-base" data-i18n="plan_ent">Enterprise</h3>
                    <div class="text-2xl font-bold price-num" data-idr="2500000">Rp 2.500.000</div>
                    <p class="text-xs muted-theme">Integrasi REST API Sanctum, multi-operator, dan audit log penuh.</p>
                </div>
            </div>
        </section>

        <!-- Official Contact Section (Real Info) -->
        <section id="contact" class="max-w-6xl mx-auto px-4 sm:px-6 py-10 border-t" style="border-color: var(--border);">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="space-y-2">
                    <h2 class="text-xl font-bold" data-i18n="contact_title">Kontak Resmi</h2>
                    <p class="muted-theme" data-i18n="contact_desc">Hubungi tim operasional CargoTrace di Pelabuhan Tanjung Priok, Jakarta Utara untuk konsultasi integrasi ekspor.</p>
                </div>
                <div class="p-5 rounded-xl border card-theme space-y-1 text-xs">
                    <div><strong>Alamat:</strong> Jl. Raya Pelabuhan No. 12, Tanjung Priok, Jakarta Utara 14310</div>
                    <div><strong>Email:</strong> ops@cargotrace.id</div>
                    <div><strong>Telepon:</strong> +62 21 4301 8890 (Senin–Jumat, 08.00–17.00 WIB)</div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t card-theme px-6 py-4 text-xs muted-theme">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} CargoTrace Global. Global Export &amp; Trade Visibility Platform.</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('public.search') }}" class="hover:underline" data-i18n="nav_track">Lacak Kiriman</a>
                <a href="{{ route('login') }}" class="hover:underline" data-i18n="nav_login">Masuk</a>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
    (() => {
        const THEME_KEY = 'cargotrace_theme';
        const LOCALE_KEY = 'cargotrace_locale';
        const RTL = ['ar', 'he', 'fa', 'ur'];
        let msgs = {};
        let currentLocale = 'id';

        const themeSelect = document.getElementById('theme-select');
        const langSelect = document.getElementById('lang-select');

        function applyTheme(t) {
            const valid = ['light', 'charcoal', 'teal'].includes(t) ? t : 'charcoal';
            document.documentElement.setAttribute('data-theme', valid);
            try { localStorage.setItem(THEME_KEY, valid); } catch (e) {}
            if (themeSelect) themeSelect.value = valid;
        }

        function formatLocalizedInfo() {
            const loc = currentLocale === 'id' ? 'id-ID' : (currentLocale === 'ar' ? 'ar-SA' : 'en-US');
            const curr = currentLocale === 'en' ? 'USD' : 'IDR';
            document.querySelectorAll('.price-num').forEach(el => {
                const idr = Number(el.getAttribute('data-idr') || 0);
                const val = curr === 'USD' ? Math.round(idr / 16000) : idr;
                el.textContent = new Intl.NumberFormat(loc, { style: 'currency', currency: curr, maximumFractionDigits: 0 }).format(val);
            });
            renderSelectedInfo();
        }

        async function applyLocale(loc) {
            currentLocale = ['id', 'en', 'ar'].includes(loc) ? loc : 'id';
            try { localStorage.setItem(LOCALE_KEY, currentLocale); } catch (e) {}
            document.documentElement.lang = currentLocale;
            document.documentElement.dir = RTL.includes(currentLocale) ? 'rtl' : 'ltr';
            if (langSelect) langSelect.value = currentLocale;

            try {
                const res = await fetch(`/lang/${currentLocale}.json`);
                if (res.ok) {
                    msgs = await res.json();
                    document.querySelectorAll('[data-i18n]').forEach(el => {
                        const k = el.getAttribute('data-i18n');
                        if (msgs[k]) el.textContent = msgs[k];
                    });
                    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                        const k = el.getAttribute('data-i18n-placeholder');
                        if (msgs[k]) el.setAttribute('placeholder', msgs[k]);
                    });
                }
            } catch (e) {}
            formatLocalizedInfo();
        }

        try { applyTheme(localStorage.getItem(THEME_KEY) || 'charcoal'); } catch (e) { applyTheme('charcoal'); }
        try { applyLocale(localStorage.getItem(LOCALE_KEY) || 'id'); } catch (e) { applyLocale('id'); }
        if (themeSelect) themeSelect.addEventListener('change', e => applyTheme(e.target.value));
        if (langSelect) langSelect.addEventListener('change', e => applyLocale(e.target.value));

        // Realistic 3D Globe (Three.js r128)
        const SHIPMENT_ROUTES = [
            { ref: 'EXP-2026-001', o: { name: 'Tanjung Priok', lat: -6.10, lon: 106.88 }, d: { name: 'Rotterdam', lat: 51.95, lon: 4.14 }, commodityKey: 'commodity_coffee', statusKey: 'status_transit', weightKg: 18500, etaDays: 14 },
            { ref: 'EXP-2026-002', o: { name: 'Belawan', lat: 3.78, lon: 98.70 }, d: { name: 'Jebel Ali', lat: 25.01, lon: 55.06 }, commodityKey: 'commodity_spices', statusKey: 'status_shipped', weightKg: 12400, etaDays: 9 },
            { ref: 'EXP-2026-003', o: { name: 'Tanjung Perak', lat: -7.21, lon: 112.73 }, d: { name: 'Shanghai', lat: 31.23, lon: 121.47 }, commodityKey: 'commodity_teak', statusKey: 'status_arrived', weightKg: 22100, etaDays: 0 },
        ];
        let activeShipment = SHIPMENT_ROUTES[0];

        function renderSelectedInfo() {
            const box = document.getElementById('globe-info-body');
            if (!box || !activeShipment) return;
            const loc = currentLocale === 'id' ? 'id-ID' : (currentLocale === 'ar' ? 'ar-SA' : 'en-US');
            const t = (k, fb) => msgs[k] || fb;
            const etaDate = new Date(Date.now() + activeShipment.etaDays * 86400000);
            const etaText = new Intl.DateTimeFormat(loc, { dateStyle: 'medium' }).format(etaDate);
            const weightText = new Intl.NumberFormat(loc).format(activeShipment.weightKg) + ' kg';

            box.innerHTML = `
                <div><span class="muted-theme">${t('label_ref', 'Referensi')}:</span> <strong>${activeShipment.ref}</strong> (${activeShipment.o.name} &rarr; ${activeShipment.d.name})</div>
                <div><span class="muted-theme">${t('label_commodity', 'Komoditas')}:</span> <strong>${t(activeShipment.commodityKey, 'Kopi Gayo')}</strong></div>
                <div><span class="muted-theme">${t('label_status', 'Status')}:</span> <strong>${t(activeShipment.statusKey, 'Transit')}</strong></div>
                <div><span class="muted-theme">${t('label_eta', 'Perkiraan Tiba')}:</span> <strong>${etaText}</strong> &bull; ${weightText}</div>
            `;
        }
        renderSelectedInfo();

        const wrap = document.getElementById('globe-wrap');
        const canvas = document.getElementById('globe-canvas');
        const labelsEl = document.getElementById('globe-labels');
        const loaderEl = document.getElementById('globe-loader');
        const btnSpin = document.getElementById('btn-toggle-spin');
        const btnAnim = document.getElementById('btn-toggle-anim');

        if (!wrap || !canvas || typeof THREE === 'undefined') return;
        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        } catch (e) {
            loaderEl.textContent = 'WebGL tidak tersedia.';
            return;
        }
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 1000);
        camera.position.set(0, 0, 3.1);

        scene.add(new THREE.AmbientLight(0xffffff, 0.55));
        const sun = new THREE.DirectionalLight(0xffffff, 1.3);
        sun.position.set(5, 2, 4);
        scene.add(sun);

        const TEX = 'https://threejs.org/examples/textures/planets/';
        const manager = new THREE.LoadingManager(() => { loaderEl.style.display = 'none'; });
        manager.onError = () => { loaderEl.textContent = 'Gagal memuat tekstur bumi.'; };
        const texLoader = new THREE.TextureLoader(manager);

        const globe = new THREE.Group();
        scene.add(globe);

        globe.add(new THREE.Mesh(
            new THREE.SphereGeometry(1, 48, 48),
            new THREE.MeshPhongMaterial({
                map: texLoader.load(TEX + 'earth_atmos_2048.jpg'),
                specularMap: texLoader.load(TEX + 'earth_specular_2048.jpg'),
                shininess: 12,
            })
        ));

        const clouds = new THREE.Mesh(
            new THREE.SphereGeometry(1.012, 48, 48),
            new THREE.MeshPhongMaterial({
                map: texLoader.load(TEX + 'earth_clouds_1024.png'),
                transparent: true, opacity: 0.75, depthWrite: false,
            })
        );
        globe.add(clouds);

        // Soft Atmosphere Glow
        scene.add(new THREE.Mesh(
            new THREE.SphereGeometry(1.12, 48, 48),
            new THREE.MeshBasicMaterial({ color: 0x2dd4bf, transparent: true, opacity: 0.08, side: THREE.BackSide, depthWrite: false })
        ));

        function ll2v(lat, lon, r = 1) {
            const phi = (90 - lat) * Math.PI / 180;
            const theta = (lon + 180) * Math.PI / 180;
            return new THREE.Vector3(-r * Math.sin(phi) * Math.cos(theta), r * Math.cos(phi), r * Math.sin(phi) * Math.sin(theta));
        }

        const markers = [];
        const arcs = [];

        function addPortLabel(lat, lon, text, shipment) {
            const el = document.createElement('button');
            el.type = 'button';
            el.className = 'port-pill';
            el.textContent = text;
            el.addEventListener('click', () => {
                activeShipment = shipment;
                renderSelectedInfo();
            });
            labelsEl.appendChild(el);
            markers.push({ pos: ll2v(lat, lon, 1.03), el });
        }

        SHIPMENT_ROUTES.forEach(s => {
            addPortLabel(s.o.lat, s.o.lon, s.o.name, s);
            addPortLabel(s.d.lat, s.d.lon, s.d.name, s);

            const A = ll2v(s.o.lat, s.o.lon, 1).normalize();
            const B = ll2v(s.d.lat, s.d.lon, 1).normalize();
            const ang = A.angleTo(B);
            const pts = [];
            for (let i = 0; i <= 64; i++) {
                const t = i / 64;
                const p = A.clone().multiplyScalar(Math.sin((1 - t) * ang) / Math.sin(ang))
                    .add(B.clone().multiplyScalar(Math.sin(t * ang) / Math.sin(ang)));
                p.multiplyScalar(1 + 0.18 * Math.sin(Math.PI * t));
                pts.push(p);
            }
            globe.add(new THREE.Line(
                new THREE.BufferGeometry().setFromPoints(pts),
                new THREE.LineBasicMaterial({ color: 0x2dd4bf, transparent: true, opacity: 0.8 })
            ));
            const dot = new THREE.Mesh(new THREE.SphereGeometry(0.016, 10, 10), new THREE.MeshBasicMaterial({ color: 0xffffff }));
            globe.add(dot);
            arcs.push({ pts, dot, t: Math.random() });
        });

        globe.rotation.set(0.18, THREE.MathUtils.degToRad(160), 0);

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let autoSpin = !reduceMotion;
        let animEnabled = !reduceMotion;
        let dragging = false, lastX = 0, lastY = 0;

        canvas.addEventListener('pointerdown', e => { dragging = true; lastX = e.clientX; lastY = e.clientY; canvas.classList.add('dragging'); });
        canvas.addEventListener('pointermove', e => {
            if (!dragging) return;
            globe.rotation.y += (e.clientX - lastX) * 0.005;
            globe.rotation.x = THREE.MathUtils.clamp(globe.rotation.x + (e.clientY - lastY) * 0.005, -1.1, 1.1);
            lastX = e.clientX; lastY = e.clientY;
        });
        const stopDrag = () => { dragging = false; canvas.classList.remove('dragging'); };
        canvas.addEventListener('pointerup', stopDrag);
        canvas.addEventListener('pointercancel', stopDrag);
        canvas.addEventListener('wheel', e => {
            e.preventDefault();
            camera.position.z = THREE.MathUtils.clamp(camera.position.z + e.deltaY * 0.002, 1.9, 4.8);
        }, { passive: false });

        if (btnSpin) {
            btnSpin.addEventListener('click', () => {
                autoSpin = !autoSpin;
                btnSpin.textContent = autoSpin ? (msgs.globe_spin_pause || 'Jeda Putar') : (msgs.globe_spin_play || 'Putar Globe');
            });
        }
        if (btnAnim) {
            btnAnim.addEventListener('click', () => {
                animEnabled = !animEnabled;
                autoSpin = animEnabled;
                btnAnim.textContent = animEnabled ? (msgs.globe_anim_off || 'Matikan Animasi') : (msgs.globe_anim_on || 'Nyalakan Animasi');
            });
        }

        let W = 0, H = 0;
        function resize() {
            const s = wrap.clientWidth;
            if (!s) return;
            W = s; H = s;
            renderer.setSize(s, s, false);
            camera.aspect = 1;
            camera.updateProjectionMatrix();
        }
        new ResizeObserver(resize).observe(wrap);
        resize();

        const tmp = new THREE.Vector3();
        function frame() {
            requestAnimationFrame(frame);
            if (animEnabled && !document.hidden) {
                if (!dragging && autoSpin) globe.rotation.y += 0.0014;
                clouds.rotation.y += 0.0004;
                for (const a of arcs) {
                    a.t = (a.t + 0.003) % 1;
                    a.dot.position.copy(a.pts[Math.floor(a.t * (a.pts.length - 1))]);
                }
            }
            globe.updateMatrixWorld(true);
            for (const m of markers) {
                tmp.copy(m.pos).applyMatrix4(globe.matrixWorld);
                const facing = tmp.clone().normalize().dot(camera.position.clone().sub(tmp).normalize()) > 0.12;
                const ndc = tmp.clone().project(camera);
                m.el.style.transform = `translate(${(ndc.x * 0.5 + 0.5) * W}px, ${(-ndc.y * 0.5 + 0.5) * H}px) translate(-50%, -130%)`;
                m.el.style.opacity = facing ? '1' : '0';
                m.el.style.pointerEvents = facing ? 'auto' : 'none';
            }
            renderer.render(scene, camera);
        }
        frame();
    })();
    </script>
</body>
</html>
