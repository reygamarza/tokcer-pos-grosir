<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TokCer POS & Grosir') }}</title>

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
<body class="antialiased bg-[#F7F6F2] text-[#1C1917] selection:bg-[#1F4E3D]/15 selection:text-[#1F4E3D]">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <!-- Backdrop Mobile -->
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black/30 backdrop-blur-[2px] lg:hidden"
            style="display: none;"
        ></div>

        <!-- SIDEBAR -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-[#E6E2DA] transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col shrink-0"
        >
            <!-- Brand -->
            <div class="flex items-center justify-between h-[72px] px-5 border-b border-[#F0EDE7]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-[#1F4E3D] text-white flex items-center justify-center font-extrabold text-sm tracking-tight shrink-0 shadow-sm group-hover:bg-[#183E30] transition-colors">
                        TC
                    </div>
                    <div class="leading-tight min-w-0">
                        <span class="block text-base font-extrabold text-[#1F4E3D] tracking-tight">TOKCER</span>
                        <span class="block text-[11px] font-medium text-[#78716C] truncate">Kelontong & Grosir</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-lg text-[#78716C] hover:bg-[#F4F2ED] hover:text-[#1C1917] flex items-center justify-center">
                    ✕
                </button>
            </div>

            <!-- Info User & Semua Role Aktif -->
            <div class="mx-4 mt-4 p-3 rounded-2xl bg-[#FAF9F6] border border-[#ECE8E1] flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#1C1917] truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] font-semibold text-[#1F4E3D] mt-0.5 truncate">
                        {{ Auth::user()->getRoleNames()->implode(' • ') ?: 'Staf' }}
                    </p>
                </div>
                <span class="w-2 h-2 rounded-full bg-[#2F7A5B] shrink-0" title="Aktif"></span>
            </div>

            <!-- Navigasi Dinamis Berdasarkan Role (Murni Modular) -->
            <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto text-[13px]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
                    <span>Dashboard Utama</span>
                </a>

                @role('Kasir')
                    <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold text-[#A8A29E] uppercase tracking-widest">Transaksi</div>
                    <a href="{{ route('kasir.pos') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('kasir.pos') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path stroke-linecap="round" d="M8 20h8M12 16v4"/></svg>
                        <span>POS Kasir Digital</span>
                    </a>
                    <a href="{{ route('kasir.pesanan-online.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('kasir.pesanan-online.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                        <span>Pesanan Online Masuk</span>
                    </a>
                    <a href="{{ route('kasir.riwayat.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('kasir.riwayat.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-7 4h8m-8 4h5M6 3h12a1 1 0 0 1 1 1v17l-3-2-3 2-3-2-3 2V4a1 1 0 0 1 1-1z"/></svg>
                        <span>Riwayat Transaksi & Void</span>
                    </a>
                @endrole

                @role('Owner')
                    <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold text-[#A8A29E] uppercase tracking-widest">Master Data</div>
                    <a href="{{ route('owner.barang.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('owner.barang.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/></svg>
                        <span>Data Barang & Grosir</span>
                    </a>
                    <a href="{{ route('owner.master.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('owner.master.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 11l8.5 8.5a2 2 0 0 0 2.8 0L21 12.8a2 2 0 0 0 0-2.8L12.5 1.5H4a1 1 0 0 0-1 1V11z"/></svg>
                        <span>Kategori & Pemasok</span>
                    </a>
                    <a href="{{ route('owner.audit.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('owner.audit.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V6l7-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/></svg>
                        <span>Audit Trail Sistem</span>
                    </a>
                    <a href="{{ route('owner.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('owner.users.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1"/><circle cx="10" cy="7" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 19v-1a3.5 3.5 0 0 0-2.5-3.3M16.5 4.2a3.5 3.5 0 0 1 0 6.6"/></svg>
                        <span>Kelola Akun Karyawan</span>
                    </a>
                    <a href="{{ route('owner.pelanggan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('owner.pelanggan.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path stroke-linecap="round" d="M6.5 16a2.5 2.5 0 0 1 5 0M14.5 10h4M14.5 14h3"/></svg>
                        <span>Pelanggan & Plafon Bon</span>
                    </a>
                @endrole

                @role('Gudang')
                    <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold text-[#A8A29E] uppercase tracking-widest">Gudang & Stok</div>
                    <a href="{{ route('gudang.pembelian.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('gudang.pembelian.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h11v10H3zM14 9h4l3 3v4h-7V9z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                        <span>Pembelian & Penerimaan</span>
                    </a>
                    <a href="{{ route('gudang.mutasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('gudang.mutasi.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4 4-4M3 12h18M17 8l4 4-4 4"/></svg>
                        <span>Kartu Mutasi Stok</span>
                    </a>
                    <a href="{{ route('gudang.opname-retur.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('gudang.opname-retur.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="17" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 4V2h6v2M9 12l2 2 4-4"/></svg>
                        <span>Stok Opname & Retur</span>
                    </a>
                    <a href="{{ route('gudang.reorder.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('gudang.reorder.*') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 0 1 13.7-5.6L20 8.5M20 4v4.5h-4.5M20 12a8 8 0 0 1-13.7 5.6L4 15.5M4 20v-4.5h4.5"/></svg>
                        <span>Usulan Reorder</span>
                    </a>
                @endrole

                @role('Finance')
                    <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold text-[#A8A29E] uppercase tracking-widest">Keuangan</div>
                    <a href="{{ route('keuangan.operasional') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('keuangan.operasional') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 12h2"/></svg>
                        <span>Utang, Piutang & Kas</span>
                    </a>
                    <a href="{{ route('keuangan.laporan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('keuangan.laporan') ? 'bg-[#1F4E3D] text-white font-bold shadow-sm' : 'text-[#57534E] font-medium hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16v-5M12 16V7M17 16v-3"/></svg>
                        <span>Laporan Keuangan</span>
                    </a>
                @endrole
            </nav>

            <!-- Logout -->
            <div class="p-3 border-t border-[#F0EDE7]">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-left text-[13px] font-semibold text-[#9A3412] hover:bg-[#FEF2EE] rounded-xl transition-colors">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 16l4-4-4-4M14 12H4"/></svg>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-[72px] bg-white/85 backdrop-blur-md border-b border-[#E6E2DA] sticky top-0 z-10 flex items-center justify-between px-4 lg:px-8 gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-[#57534E] hover:bg-[#F4F2ED] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="font-extrabold text-[#1C1917] text-base sm:text-lg tracking-tight truncate">
                        @yield('title', 'Sistem Informasi TokCer')
                    </h1>
                </div>

                <!-- Indikator Notifikasi Stok Minimum Otomatis -->
                @php
                    $stokMenipisCount = \App\Models\Barang::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->where('status_aktif', true)->count();
                @endphp
                <div class="flex items-center gap-3 shrink-0">
                    @if($stokMenipisCount > 0)
                        <a href="{{ route('owner.barang.index', ['filter' => 'menipis']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-full bg-[#FEF6E7] text-[#9A5B13] border border-[#F6DFB7] hover:bg-[#FDECD0] transition-colors tabular-nums">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D97706]"></span>
                            {{ $stokMenipisCount }} Barang Stok Menipis
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                            ✓ Stok Aman
                        </span>
                    @endif
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-5 p-4 rounded-2xl bg-[#EAF2EE] border border-[#CBE0D6] text-[#1F4E3D] text-sm font-medium flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#1F4E3D] text-white text-xs flex items-center justify-center shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 p-4 rounded-2xl bg-[#FEF2EE] border border-[#F6CEC2] text-[#9A3412] text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
