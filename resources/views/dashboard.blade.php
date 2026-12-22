<x-app-layout>
    @section('title', 'Dashboard Utama')

    <div class="space-y-6">
        <!-- 1. KARTU KPI UTAMA -->
        @php
            $kpiGrid = match(true) {
                auth()->user()->hasRole('Owner') => 'sm:grid-cols-2 xl:grid-cols-4',
                auth()->user()->hasAnyRole(['Finance', 'Kasir']) => 'sm:grid-cols-2',
                default => 'grid-cols-1',
            };
        @endphp

        <div class="grid grid-cols-1 {{ $kpiGrid }} gap-4 sm:gap-5">
            @hasanyrole('Owner|Finance|Kasir')
                <div class="bg-white rounded-2xl border border-[#E6E2DA] p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)]">
                    <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Omzet Kasir Hari Ini</p>
                    <p class="mt-2.5 text-2xl font-extrabold text-[#1F4E3D] tabular-nums tracking-tight">
                        Rp {{ number_format($omzetHariIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-1.5 text-xs text-[#78716C] tabular-nums">{{ $transaksiHariIni }} transaksi selesai</p>
                </div>
            @endhasanyrole

            @hasanyrole('Owner|Kasir')
                <div class="bg-white rounded-2xl border border-[#E6E2DA] p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)] flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Pesanan Online Aktif</p>
                        <p class="mt-2.5 text-2xl font-extrabold text-[#1E4F7A] tabular-nums tracking-tight">
                            {{ $pesananOnlineBaru }} Pesanan
                        </p>
                    </div>
                    @hasrole('Kasir')
                    <a href="{{ route('kasir.pesanan-online.index') }}" class="mt-1.5 inline-flex items-center text-xs font-bold text-[#1E4F7A] hover:underline">
                        Lihat antrean online →
                    </a>
                    @endhasrole
                </div>
            @endhasanyrole

            @hasanyrole('Owner|Gudang')
                <div class="bg-white rounded-2xl border border-[#E6E2DA] p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)] flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Stok Menyentuh Batas</p>
                        <p class="mt-2.5 text-2xl font-extrabold {{ $stokMenipisCount > 0 ? 'text-[#9A5B13]' : 'text-[#1C1917]' }} tabular-nums tracking-tight">
                            {{ $stokMenipisCount }} Barang
                        </p>
                    </div>
                    @hasrole('Gudang')
                    <a href="{{ route('gudang.reorder.index') }}" class="mt-1.5 inline-flex items-center text-xs font-bold text-[#9A5B13] hover:underline">
                        Buat usulan reorder →
                    </a>
                    @endhasrole
                </div>
            @endhasanyrole

            @hasanyrole('Owner|Finance')
                <div class="bg-white rounded-2xl border border-[#E6E2DA] p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)] flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Total Piutang / Bon Aktif</p>
                        <p class="mt-2.5 text-2xl font-extrabold text-[#9A3412] tabular-nums tracking-tight">
                            Rp {{ number_format($piutangAktif, 0, ',', '.') }}
                        </p>
                    </div>
                    @hasrole('Keuangan')
                    <a href="{{ route('keuangan.operasional') }}" class="mt-1.5 inline-flex items-center text-xs font-bold text-[#9A3412] hover:underline">
                        Kelola tagihan bon →
                    </a>
                    @endhasrole
                </div>
            @endhasanyrole
        </div>

        <!-- 2. GRAFIK TREN OMZET 7 HARI + TOP 5 PRODUK TERLARIS -->
        @php
            $tengahGrid = auth()->user()->hasAnyRole(['Owner', 'Finance']) ? 'lg:grid-cols-3' : 'grid-cols-1';
        @endphp

        <div class="grid grid-cols-1 {{ $tengahGrid }} gap-5 sm:gap-6">
            @hasanyrole('Owner|Finance')
                <!-- Grafik Omzet -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E6E2DA] p-6 shadow-[0_1px_3px_rgba(28,25,23,0.03)]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                        <div>
                            <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Tren Omzet 7 Hari Terakhir</h2>
                            <p class="text-xs text-[#78716C] mt-0.5">Gabungan penjualan POS Kasir & Pesanan Online Lunas</p>
                        </div>
                        <span class="self-start sm:self-auto px-3 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                            Live Analytics
                        </span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="omzetChart"></canvas>
                    </div>
                </div>
            @endhasanyrole

            <!-- Top 5 Produk Terlaris -->
            <div class="bg-white rounded-2xl border border-[#E6E2DA] p-6 shadow-[0_1px_3px_rgba(28,25,23,0.03)]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Top 5 Produk Terlaris</h2>
                <p class="text-xs text-[#78716C] mt-0.5 pb-3.5 mb-3.5 border-b border-[#F0EDE7]">
                    Berdasarkan total unit terjual di kasir
                </p>

                <div class="space-y-3">
                    @forelse($produkTerlaris as $idx => $item)
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-xl bg-[#FAF9F6] border border-[#ECE8E1] text-[#57534E] font-extrabold text-xs flex items-center justify-center shrink-0 tabular-nums">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#1C1917] truncate">{{ $item->nama_barang }}</div>
                                    @hasanyrole('Owner|Finance')
                                        <div class="text-xs text-[#78716C] tabular-nums">Omzet: Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</div>
                                    @endhasanyrole
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-[#EAF2EE] text-[#1F4E3D] font-bold text-xs shrink-0 tabular-nums">
                                {{ number_format($item->total_terjual) }} {{ $item->satuan }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-[#A8A29E] py-10 text-center">Belum ada data penjualan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 3. TABEL WATCHLIST STOK MENIPIS -->
        @hasanyrole('Owner|Gudang')
            @if($daftarStokKritis->isNotEmpty())
                <div class="bg-white rounded-2xl border border-[#F6DFB7] overflow-hidden shadow-[0_1px_3px_rgba(28,25,23,0.03)]">
                    <div class="px-6 py-4 bg-[#FEFBF3] border-b border-[#F6DFB7] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-[#9A5B13]">Daftar Barang Menyentuh Batas Stok Minimum</h2>
                            <p class="text-xs text-[#B47120] mt-0.5">Segera lakukan pemesanan ulang agar stok toko tidak kosong.</p>
                        </div>
                        @hasrole('Gudang')
                        <a href="{{ route('gudang.reorder.index') }}" class="self-start sm:self-auto px-4 py-2 bg-[#9A5B13] hover:bg-[#7F4A0E] text-white text-xs font-bold rounded-xl transition-colors whitespace-nowrap">
                            Ajukan Reorder →
                        </a>
                        @endhasrole
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-[#FAF9F6] border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                    <th class="py-3 px-6">Kode SKU</th>
                                    <th class="py-3 px-6">Nama Barang</th>
                                    <th class="py-3 px-6">Kategori</th>
                                    <th class="py-3 px-6 text-center">Stok Saat Ini</th>
                                    <th class="py-3 px-6 text-center">Batas Minimum</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0EDE7]">
                                @foreach($daftarStokKritis as $sk)
                                    <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                        <td class="py-3 px-6 text-xs font-semibold text-[#78716C] tabular-nums whitespace-nowrap">{{ $sk->kode_sku }}</td>
                                        <td class="py-3 px-6 font-bold text-[#1C1917]">{{ $sk->nama_barang }}</td>
                                        <td class="py-3 px-6 text-xs text-[#78716C]">{{ $sk->kategori->nama_kategori ?? '-' }}</td>
                                        <td class="py-3 px-6 text-center font-extrabold text-[#9A3412] tabular-nums whitespace-nowrap">{{ $sk->stok_saat_ini }} {{ $sk->satuan }}</td>
                                        <td class="py-3 px-6 text-center text-xs font-semibold text-[#57534E] tabular-nums whitespace-nowrap">{{ $sk->stok_minimum }} {{ $sk->satuan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endhasanyrole
    </div>

    @hasanyrole('Owner|Finance')
        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('omzetChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Omzet Harian (Rp)',
                            data: @json($chartOmzet),
                            borderColor: '#1F4E3D',
                            backgroundColor: 'rgba(31, 78, 61, 0.08)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#1F4E3D',
                            pointBorderWidth: 2.5,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1C1917',
                                padding: 10,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (context) => 'Rp ' + Number(context.raw).toLocaleString('id-ID')
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#78716C', font: { family: 'Plus Jakarta Sans', size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#F0EDE7' },
                                ticks: {
                                    color: '#78716C',
                                    font: { family: 'Plus Jakarta Sans', size: 11 },
                                    callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });
            }
        </script>
    @endhasanyrole
</x-app-layout>
