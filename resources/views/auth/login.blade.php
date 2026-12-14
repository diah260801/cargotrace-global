<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" data-theme="charcoal">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nst Track &bull; Masuk Portal</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root, [data-theme="charcoal"] {
            --bg: #0f1629;
            --surface: #17203a;
            --border: #283558;
            --text: #f8fafc;
            --muted: #cbd5e1;
            --accent: #f472b6;
            --accent-ink: #0f172a;
        }
        [data-theme="light"] {
            --bg: #e8f0fe;
            --surface: #f5f3ff;
            --border: #c7d7fe;
            --text: #1e293b;
            --muted: #475569;
            --accent: #ec4899;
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
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .card-theme { background-color: var(--surface); border-color: var(--border); }
        .muted-theme { color: var(--muted); }
        .accent-btn { background-color: var(--accent); color: var(--accent-ink); }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased">

    <header class="border-b card-theme px-4 sm:px-6 py-3.5">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/logo.svg') }}" alt="Nst Track Logo" class="w-8 h-8 rounded-xl shadow-sm">
                <div>
                    <span class="font-bold text-base tracking-tight block leading-none">Nst Track</span>
                    <span class="text-[11px] muted-theme" data-i18n="brand_sub">Pengiriman Internasional</span>
                </div>
            </a>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                @include('partials.world-language-switcher')
                <select id="theme-select" aria-label="Pilih Tema" class="px-2.5 py-1.5 rounded-lg border card-theme focus:outline-none cursor-pointer">
                    <option value="charcoal" data-i18n="theme_charcoal">Gelap Arang</option>
                    <option value="light" data-i18n="theme_light">Terang</option>
                    <option value="teal" data-i18n="theme_teal">Hijau Teal</option>
                </select>
                <select id="lang-select" aria-label="Pilih Bahasa" class="px-2.5 py-1.5 rounded-lg border card-theme focus:outline-none cursor-pointer">
                    <option value="id">Bahasa Indonesia</option>
                    <option value="en">English</option>
                    <option value="ar">العربية</option>
                </select>
                <a href="{{ route('public.search') }}" class="px-3 py-1.5 rounded-lg border card-theme hover:opacity-80" data-i18n="nav_track">
                    Lacak Kiriman
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md rounded-2xl border card-theme p-6 sm:p-8 space-y-5">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold" data-i18n="login_title">Masuk ke Akun Anda</h1>
                <p class="text-xs muted-theme" data-i18n="login_subtitle">
                    Masuk menggunakan akun Administrator, Operator, atau Eksportir untuk mengelola pengiriman.
                </p>
            </div>

            @if($errors->any())
            <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/40 text-rose-400 text-xs">
                {{ $errors->first() }}
            </div>
            @endif

            <form id="login-form" action="{{ route('login') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium muted-theme mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@cargotrace.test" required autofocus autocomplete="email"
                        class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                    @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium muted-theme mb-1">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password"
                            class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-2.5 text-xs muted-theme hover:underline">
                            Lihat
                        </button>
                    </div>
                    @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs muted-theme">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('public.search') }}" class="underline" data-i18n="nav_track">Lacak Kiriman</a>
                </div>

                <button id="login-submit-btn" type="submit" class="w-full py-2.5 px-4 rounded-lg accent-btn font-semibold text-sm hover:opacity-90 transition">
                    <span data-i18n="login_submit">Masuk Portal</span>
                </button>
            </form>

            <div class="pt-3 border-t card-theme text-center text-xs muted-theme">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold underline" style="color: var(--accent);">Daftar Akun Baru</a>
            </div>
        </div>
    </main>

    <footer class="border-t card-theme px-6 py-3 text-center text-xs muted-theme">
        &copy; {{ date('Y') }} CargoTrace Global. Indonesian Export &amp; Logistics Visibility.
    </footer>

    <script>
        function togglePasswordVisibility() {
            const pass = document.getElementById('password');
            if (pass) pass.type = pass.type === 'password' ? 'text' : 'password';
        }

        const loginForm = document.getElementById('login-form');
        const loginSubmitBtn = document.getElementById('login-submit-btn');
        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', () => {
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.classList.add('opacity-75');
            });
        }

        const THEME_KEY = 'cargotrace_theme';
        const LOCALE_KEY = 'cargotrace_locale';
        const RTL = ['ar', 'he', 'fa', 'ur'];
        const themeSelect = document.getElementById('theme-select');
        const langSelect = document.getElementById('lang-select');

        function applyTheme(t) {
            const valid = ['light', 'charcoal', 'teal'].includes(t) ? t : 'charcoal';
            document.documentElement.setAttribute('data-theme', valid);
            try { localStorage.setItem(THEME_KEY, valid); } catch (e) {}
            if (themeSelect) themeSelect.value = valid;
        }

        async function applyLocale(loc) {
            const valid = ['id', 'en', 'ar'].includes(loc) ? loc : 'id';
            try { localStorage.setItem(LOCALE_KEY, valid); } catch (e) {}
            document.documentElement.lang = valid;
            document.documentElement.dir = RTL.includes(valid) ? 'rtl' : 'ltr';
            if (langSelect) langSelect.value = valid;
            try {
                const res = await fetch(`/lang/${valid}.json`);
                if (res.ok) {
                    const msgs = await res.json();
                    document.querySelectorAll('[data-i18n]').forEach(el => {
                        const k = el.getAttribute('data-i18n');
                        if (msgs[k]) el.textContent = msgs[k];
                    });
                }
            } catch (e) {}
        }

        try { applyTheme(localStorage.getItem(THEME_KEY) || 'charcoal'); } catch (e) { applyTheme('charcoal'); }
        try { applyLocale(localStorage.getItem(LOCALE_KEY) || 'id'); } catch (e) { applyLocale('id'); }
        if (themeSelect) themeSelect.addEventListener('change', e => applyTheme(e.target.value));
        if (langSelect) langSelect.addEventListener('change', e => applyLocale(e.target.value));
    </script>
</body>
</html>
