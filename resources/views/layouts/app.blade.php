<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gotrip — Aplikasi Pariwisata & Open Trip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 8% 0%, rgba(13, 148, 136, 0.13), transparent 36%),
                radial-gradient(circle at 92% 12%, rgba(2, 132, 199, 0.11), transparent 38%),
                radial-gradient(circle at 50% 100%, rgba(217, 119, 6, 0.09), transparent 45%),
                #eef6f2;
        }
        @media print {
            nav, footer, .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-gradient-to-r from-emerald-950 via-teal-900 to-cyan-950 text-white border-b border-emerald-700/40 sticky top-0 z-40 shadow-md no-print">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('trips.index') }}" class="flex items-center gap-2.5 font-extrabold text-xl tracking-tight text-white">
                <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-amber-300 via-amber-400 to-orange-500 text-slate-950 flex items-center justify-center text-sm font-extrabold shadow-sm">
                    GT
                </span>
                <span>Go<span class="text-amber-300">trip</span></span>
            </a>

            <div class="flex items-center gap-4 md:gap-5 text-sm font-medium">
                <a href="{{ route('trips.index') }}" class="text-emerald-100 hover:text-amber-300 transition">
                    Paket Wisata
                </a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="text-emerald-100 hover:text-amber-300 transition">
                        Pesanan & E-Tiket
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-1.5 rounded-full bg-amber-400 text-slate-950 font-bold shadow-sm hover:bg-amber-300 transition">
                            Panel Admin
                        </a>
                    @endif
                    <span class="hidden md:inline text-emerald-600">|</span>
                    <span class="hidden md:inline px-3 py-1 rounded-full bg-white/10 text-emerald-50 text-xs font-semibold">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full bg-rose-500/20 border border-rose-300/30 text-rose-200 hover:bg-rose-500 hover:text-white font-semibold text-xs transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-full text-emerald-100 hover:bg-white/10 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 font-bold hover:from-amber-300 hover:to-orange-300 shadow-sm transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-300/80 text-emerald-900 text-sm font-medium shadow-sm no-print">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-300/80 text-rose-800 text-sm shadow-sm no-print">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-emerald-800/30 bg-gradient-to-r from-emerald-950 via-teal-950 to-cyan-950 text-emerald-100/85 py-6 text-center text-xs no-print">
        &copy; {{ date('Y') }} Gotrip &bull; Jelajah Gunung, Lembah, Pulau & Budaya Nusantara
    </footer>
</body>
</html>