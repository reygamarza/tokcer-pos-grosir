<x-app-layout>
    @section('title', 'Laporan Keuangan & Estimasi Laba/Rugi')

    <div class="space-y-6">
        <!-- Filter Periode -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 print:hidden">
            <form method="GET" action="{{ route('keuangan.laporan') }}" class="flex flex-wrap items-end justify-between gap-4 text-sm">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Dari Tanggal</label>
                        <input type="date" name="dari" value="{{ $dari }}" class="rounded-lg border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Sampai Tanggal</label>
                        <input type="date" name="sampai" value="{{ $sampai }}" class="rounded-lg border-slate-300">
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-slate-800 text-white font-semibold rounded-lg hover:bg-slate-700">Tampilkan Laporan</button>
                </div>

                <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">
                    🖨️ Cetak / Simpan PDF
                </button>
            </form>
        </div>

        <!-- Kop Laporan Khusus Saat Dicetak -->
        <div class="hidden print:block border-b-2 border-slate-800 pb-3 mb-4">
            <h1 class="text-xl font-bold">LAPORAN KEUANGAN & LABA/RUGI — TOKO KELONTONG & GROSIR TOKCER</h1>
            <p class="text-xs text-slate-600">Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</p>
        </div>

        <!-- Ringkasan Laba / Rugi (FR-15) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <p class="text-xs font-semibold text-slate-400 uppercase">Total Omzet Penjualan</p>
                <p class="mt-2 text-2xl font-bold text-slate-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Modal Pokok (HPP): Rp {{ number_format($totalHpp, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <p class="text-xs font-semibold text-slate-400 uppercase">Laba Kotor Penjualan</p>
                <p class="mt-2 text-2xl font-bold text-blue-600">Rp {{ number_format($labaKotor, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Biaya Operasional: -Rp {{ number_format($biayaOperasional, 0, ',', '.') }}</p>
            </div>

            <div class="bg-slate-900 rounded-xl shadow-sm p-6 text-white">
                <p class="text-xs font-semibold text-slate-400 uppercase">Estimasi Laba Bersih Periode Ini</p>
                <p class="mt-2 text-3xl font-extrabold {{ $labaBersih >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-400">Termasuk pemasukan lain: Rp {{ number_format($pemasukanLain, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Posisi Utang & Piutang Berjalan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Total Piutang Pelanggan (Belum Lunas)</p>
                    <p class="mt-1 text-xl font-bold text-rose-600">Rp {{ number_format($totalPiutangBelumLunas, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('keuangan.operasional') }}" class="text-xs text-emerald-600 font-semibold hover:underline">Kelola Piutang →</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Total Utang ke Pemasok (Belum Lunas)</p>
                    <p class="mt-1 text-xl font-bold text-amber-600">Rp {{ number_format($totalUtangBelumLunas, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('keuangan.operasional') }}" class="text-xs text-emerald-600 font-semibold hover:underline">Kelola Utang →</a>
            </div>
        </div>
    </div>
</x-app-layout>
