<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nst Track &bull; International Logistics</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col justify-between text-[#27324A] antialiased" style="background: linear-gradient(135deg, #FFF8FC 0%, #FCE4EC 48%, #BDE0FE 100%);">

    <header class="px-6 py-4 border-b border-blue-200/70 bg-white/60 backdrop-blur-md">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/logo.svg') }}" alt="Nst Track Logo" class="w-9 h-9 rounded-xl shadow-sm">
                <div>
                    <span class="font-bold text-base tracking-tight block leading-none text-[#27324A]">Nst Track</span>
                    <span class="text-[11px] text-[#5B8DEF] font-medium">International Logistics</span>
                </div>
            </a>
            <nav class="flex items-center gap-2.5 text-sm">
                <a href="{{ route('public.search') }}" class="px-3.5 py-1.5 rounded-lg border border-blue-200 bg-white/70 hover:bg-white transition">Lacak Resi</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold shadow hover:opacity-90 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg border border-pink-200 bg-white/70 hover:bg-white transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold shadow hover:opacity-90 transition">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="max-w-3xl w-full rounded-3xl border border-blue-200/80 bg-white/70 backdrop-blur-xl p-8 sm:p-12 shadow-xl text-center space-y-6">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700 border border-pink-200">
                Pengiriman &amp; Pelacakan Antar Negara
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900">
                Nst Track &mdash; Pengiriman Internasional Lebih Mudah
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
                Kelola pengiriman laut, udara, dan darat antar negara, pantau rute satelit &amp; peta global, serta hitung estimasi biaya dan perbandingan mata uang setiap negara.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-sm shadow-lg hover:opacity-90 transition">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-sm shadow-lg hover:opacity-90 transition">Daftar Akun Baru</a>
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl border border-blue-300 bg-white/80 text-slate-800 font-semibold text-sm hover:bg-white transition">Masuk Portal</a>
                @endauth
                <a href="{{ route('public.search') }}" class="px-6 py-3 rounded-xl border border-pink-300 bg-pink-50/80 text-pink-700 font-semibold text-sm hover:bg-pink-100 transition">Lacak Kiriman</a>
            </div>
        </div>
    </main>

    <footer class="px-6 py-4 text-center text-xs text-slate-600 border-t border-blue-200/60 bg-white/40">
        &copy; {{ date('Y') }} Nst Track. International Shipment &amp; Currency Platform.
    </footer>
</body>
</html>