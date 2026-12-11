<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Online - Toko Kelontong & Grosir TokCer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <!-- Navbar Publik -->
    <nav class="bg-slate-900 text-white sticky top-0 z-30 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('katalog.index') }}" class="text-lg font-extrabold text-emerald-400 tracking-wide">
                TOKCER <span class="text-xs font-normal text-slate-300 hidden sm:inline">| Katalog Grosir & Eceran Kang Aden</span>
            </a>

            <div class="flex items-center gap-4 text-sm">
                @auth
                    @role('Pelanggan')
                        <a href="{{ route('pelanggan.pesanan') }}" class="text-slate-200 hover:text-emerald-400 font-medium">Pesanan Saya</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-3 py-1.5 bg-emerald-600 rounded-lg font-semibold hover:bg-emerald-700">Dashboard Internal</a>
                    @endrole
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-rose-400 hover:underline text-xs">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg">Masuk / Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
