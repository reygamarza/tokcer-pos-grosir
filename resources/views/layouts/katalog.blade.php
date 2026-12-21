<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Online - Toko Kelontong & Grosir TokCer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-[#F7F6F2] text-[#1C1917] antialiased selection:bg-[#1F4E3D]/15 selection:text-[#1F4E3D]">
    <!-- Navbar Publik -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-[#E6E2DA] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('katalog.index') }}" class="flex items-center gap-3 group min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#1F4E3D] text-white flex items-center justify-center font-extrabold text-sm tracking-tight shrink-0 shadow-sm group-hover:bg-[#183E30] transition-colors">
                    TC
                </div>
                <div class="leading-tight min-w-0">
                    <span class="block text-lg font-extrabold text-[#1F4E3D] tracking-tight">TOKCER</span>
                    <span class="block text-[11px] font-medium text-[#78716C] truncate hidden sm:block">Grosir & Eceran Kang Aden • Bandung</span>
                </div>
            </a>

            <div class="hidden md:inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EAF2EE] border border-[#CBE0D6] text-[12px] font-semibold text-[#1F4E3D]">
                <span class="w-2 h-2 rounded-full bg-[#2F7A5B]"></span>
                Buka • 07:00 – 21:00
            </div>

            <div class="flex items-center gap-2 sm:gap-3 text-sm shrink-0">
                @auth
                    @role('Pelanggan')
                        <a href="{{ route('pelanggan.pesanan') }}" class="px-3.5 py-2 rounded-xl text-[#44403C] hover:text-[#1F4E3D] hover:bg-[#F1EFEA] font-semibold transition-colors">
                            Pesanan Saya
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-[#1F4E3D] text-white rounded-xl font-semibold hover:bg-[#183E30] transition-colors shadow-sm">
                            Dashboard Internal
                        </a>
                    @endrole

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl text-[#9A3412] hover:bg-[#FEF2EE] text-xs font-semibold transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] text-white font-semibold rounded-xl transition-colors shadow-sm">
                        Masuk / Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 pb-28 lg:pb-12">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
