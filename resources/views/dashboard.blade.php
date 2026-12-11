<x-app-layout>
    @section('title', 'Dashboard Utama TokCer')

    <div class="space-y-6">
        <!-- 1. KARTU KPI UTAMA -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase">Omzet Kasir Hari Ini</p>
                <p class="mt-2 text-2xl font-extrabold text-emerald-600">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $transaksiHariIni }} transaksi selesai</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase">Pesanan Online Aktif</p>
                <p class="mt-2 text-2xl font-extrabold text-blue-600">{{ $pesananOnlineBaru }} Pesanan</p>
                <a href="{{ route('kasir.pesanan-online.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">Lihat antrean online →</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase">Peringatan Stok Minimum</p>
                <p class="mt-2 text-2xl font-extrabold {{ $stokMenipisCount > 0 ? 'text-amber-600' : 'text-slate-700' }}">{{ $stokMenipisCount }} Barang</p>
                <a href="{{ route('gudang.reorder.index') }}" class="mt-1 inline-block text-xs text-amber-700 hover:underline">Buat usulan reorder →</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase">Total Piutang / Bon Aktif</p>
                <p class="mt-2 text-2xl font-extrabold text-rose-600">Rp {{ number_format($piutangAktif, 0, ',', '.') }}</p>
                @hasanyrole('Owner|Finance')
                    <a href="{{ route('keuangan.operasional') }}" class="mt-1 inline-block text-xs text-rose-600 hover:underline">Kelola tagihan bon →</a>
                @endhasanyrole
            </div>
        </div>

        <!-- 2. GRAFIK TREN OMZET 7 HARI + TOP 5 PRODUK TERLARIS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Grafik Omzet (2/3 kolom) -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Tren Omzet 7 Hari Terakhir</h2>
                        <p class="text-xs text-slate-500">Gabungan penjualan POS Kasir & Pesanan Online Lunas</p>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700">Live Analytics</span>
                </div>
                <div class="relative h-64">
                    <canvas id="omzetChart"></canvas>
                </div>
            </div>

            <!-- Top 5 Produk Terlaris (1/3 kolom) -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-base font-bold text-slate-800 mb-1">Top 5 Produk Terlaris</h2>
                <p class="text-xs text-slate-500 border-b pb-3 mb-3">Berdasarkan total unit terjual di kasir</p>

                <div class="space-y-3">
                    @forelse($produkTerlaris as $idx => $item)
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="truncate">
                                    <div class="font-semibold text-slate-800 truncate">{{ $item->nama_barang }}</div>
                                    <div class="text-xs text-slate-400">Omzet: Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs shrink-0">
                                {{ number_format($item->total_terjual) }} {{ $item->satuan }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-8 text-center">Belum ada data penjualan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 3. TABEL WATCHLIST STOK MENIPIS (FR-16) -->
        @if($daftarStokKritis->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-amber-200 p-6">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-base font-bold text-amber-900">⚠️ Daftar Barang Menyentuh Batas Stok Minimum (FR-16)</h2>
                <a href="{{ route('gudang.reorder.index') }}" class="px-3 py-1.5 bg-amber-600 text-white text-xs font-semibold rounded-lg hover:bg-amber-700">
                    Ajukan Reorder Sekarang →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-amber-50/70 border-b border-amber-200 text-amber-900 text-xs">
                            <th class="py-2 px-3">Kode SKU</th>
                            <th class="py-2 px-3">Nama Barang</th>
                            <th class="py-2 px-3">Kategori</th>
                            <th class="py-2 px-3 text-center">Stok Saat Ini</th>
                            <th class="py-2 px-3 text-center">Batas Minimum</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @foreach($daftarStokKritis as $sk)
                        <tr>
                            <td class="py-2 px-3 font-mono text-xs">{{ $sk->kode_sku }}</td>
                            <td class="py-2 px-3 font-semibold text-slate-800">{{ $sk->nama_barang }}</td>
                            <td class="py-2 px-3 text-xs text-slate-500">{{ $sk->kategori->nama_kategori ?? '-' }}</td>
                            <td class="py-2 px-3 text-center font-bold text-rose-600">{{ $sk->stok_saat_ini }} {{ $sk->satuan }}</td>
                            <td class="py-2 px-3 text-center text-slate-600">{{ $sk->stok_minimum }} {{ $sk->satuan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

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
                        borderColor: '#059669',
                        backgroundColor: 'rgba(16, 185, 129, 0.12)',
                        borderWidth: 3,
                        pointBackgroundColor: '#059669',
                        pointRadius: 4,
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
                            callbacks: {
                                label: (context) => 'Rp ' + Number(context.raw).toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
