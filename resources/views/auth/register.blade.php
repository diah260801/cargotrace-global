<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" data-theme="charcoal">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nst Track &bull; Daftar Akun</title>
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
            --bg: #faf9f6;
            --surface: #ffffff;
            --border: #e4e4e7;
            --text: #18181b;
            --muted: #52525b;
            --accent: #0f766e;
            --accent-ink: #ffffff;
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
                    <span class="text-[11px] muted-theme">Pengiriman &amp; Pelacakan Internasional</span>
                </div>
            </a>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                @include('partials.world-language-switcher')
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border card-theme hover:opacity-80">Masuk</a>
                <a href="{{ route('public.search') }}" class="px-3 py-1.5 rounded-lg border card-theme hover:opacity-80">Lacak Kiriman</a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md rounded-2xl border card-theme p-6 sm:p-8 space-y-5">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">Daftar Akun Pengguna</h1>
                <p class="text-xs muted-theme">
                    Buat akun untuk memantau pengiriman internasional dan melihat estimasi biaya ekspor.
                </p>
            </div>

            @if($errors->any())
            <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/40 text-rose-400 text-xs">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-medium muted-theme mb-1">Nama Lengkap / Perusahaan</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: PT Nusantara Logistik" required autofocus
                        class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium muted-theme mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" required autocomplete="email"
                        class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium muted-theme mb-1">Kata Sandi (minimal 6 karakter)</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="new-password"
                        class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium muted-theme mb-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password"
                        class="w-full px-3.5 py-2.5 rounded-lg border card-theme focus:outline-none">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg accent-btn font-semibold text-sm hover:opacity-90 transition">
                    Daftar &amp; Masuk Portal
                </button>
            </form>

            <div class="pt-3 border-t card-theme text-center text-xs muted-theme">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold underline" style="color: var(--accent);">Masuk di sini</a>
            </div>
        </div>
    </main>

    <footer class="border-t card-theme px-6 py-3 text-center text-xs muted-theme">
        &copy; {{ date('Y') }} CargoTrace Global. International Shipment Management.
    </footer>
</body>
</html>