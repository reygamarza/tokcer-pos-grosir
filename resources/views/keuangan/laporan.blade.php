<x-app-layout>
    @section('title', 'Laporan Keuangan & Estimasi Laba/Rugi')

    <div class="space-y-6">
        <!-- Filter Periode -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] p-5 print:hidden">
            <form method="GET" action="{{ route('keuangan.laporan') }}" class="flex flex-wrap items-end justify-between gap-4 text-sm">
                <div class="flex flex-wrap items-end gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Dari Tanggal</label>
                        <input
                            type="date"
                            name="dari"
                            value="{{ $dari }}"
                            class="rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-xs font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="sampai"
                            value="{{ $sampai }}"
                            class="rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-xs font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                    </div>
                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-[#1C1917] hover:bg-[#292524] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all"
                    >
                        Tampilkan Laporan
                    </button>
                </div>

                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6v-6z"/>
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </button>
            </form>
        </div>

        <!-- Kop Laporan Khusus Saat Dicetak -->
        <div class="hidden print:block border-b-2 border-[#1C1917] pb-3 mb-4">
            <h1 class="text-xl font-extrabold text-[#1C1917]">LAPORAN KEUANGAN & LABA/RUGI — TOKO KELONTONG & GROSIR TOKCER</h1>
            <p class="text-xs text-[#57534E] mt-1 tabular-nums">
                Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
            </p>
        </div>

        <!-- Ringkasan Laba / Rugi -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] p-6">
                <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Total Omzet Penjualan</p>
                <p class="mt-2.5 text-2xl font-extrabold text-[#1C1917] tabular-nums tracking-tight">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </p>
                <p class="mt-1.5 text-xs text-[#78716C] tabular-nums">
                    Modal Pokok (HPP): Rp {{ number_format($totalHpp, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] p-6">
                <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Laba Kotor Penjualan</p>
                <p class="mt-2.5 text-2xl font-extrabold text-[#1E4F7A] tabular-nums tracking-tight">
                    Rp {{ number_format($labaKotor, 0, ',', '.') }}
                </p>
                <p class="mt-1.5 text-xs text-[#78716C] tabular-nums">
                    Biaya Operasional: -Rp {{ number_format($biayaOperasional, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-[#1F4E3D] rounded-2xl shadow-sm p-6 text-white print:bg-white print:text-[#1C1917] print:border print:border-[#1C1917]">
                <p class="text-[11px] font-bold text-white/75 uppercase tracking-wider print:text-[#57534E]">
                    Estimasi Laba Bersih Periode Ini
                </p>
                <p class="mt-2.5 text-3xl font-extrabold tabular-nums tracking-tight {{ $labaBersih >= 0 ? 'text-white print:text-[#1F4E3D]' : 'text-[#FECACA] print:text-[#9A3412]' }}">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </p>
                <p class="mt-1.5 text-xs text-white/75 tabular-nums print:text-[#78716C]">
                    Termasuk pemasukan lain: Rp {{ number_format($pemasukanLain, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Posisi Utang & Piutang Berjalan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] p-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Total Piutang Pelanggan (Belum Lunas)</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#9A3412] tabular-nums tracking-tight">
                        Rp {{ number_format($totalPiutangBelumLunas, 0, ',', '.') }}
                    </p>
                </div>
                <a href="{{ route('keuangan.operasional') }}" class="text-xs font-bold text-[#1F4E3D] hover:underline whitespace-nowrap print:hidden">
                    Kelola Piutang →
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] p-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">Total Utang ke Pemasok (Belum Lunas)</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#9A5B13] tabular-nums tracking-tight">
                        Rp {{ number_format($totalUtangBelumLunas, 0, ',', '.') }}
                    </p>
                </div>
                <a href="{{ route('keuangan.operasional') }}" class="text-xs font-bold text-[#1F4E3D] hover:underline whitespace-nowrap print:hidden">
                    Kelola Utang →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
