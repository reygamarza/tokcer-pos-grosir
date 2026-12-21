@extends('layouts.katalog')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1C1917] tracking-tight">Pesanan Saya</h1>
            <p class="text-sm text-[#78716C] mt-0.5">Pantau status dan lihat invoice pesanan online Anda di TokCer.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="self-start sm:self-auto px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] text-white text-xs font-bold rounded-xl shadow-sm transition-colors">
            + Belanja Lagi
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-[#E6E2DA] shadow-[0_4px_20px_rgba(28,25,23,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#FAF9F6] border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                        <th class="py-3.5 px-5">No. Pesanan</th>
                        <th class="py-3.5 px-5">Tanggal</th>
                        <th class="py-3.5 px-5 text-right">Total</th>
                        <th class="py-3.5 px-5 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0EDE7]">
                    @forelse($pesanans as $p)
                        @php
                            $badgeClass = match($p->status_pesanan) {
                                'menunggu_pembayaran' => 'bg-[#FEF6E7] text-[#9A5B13] border-[#F6DFB7]',
                                'diproses'            => 'bg-[#EEF4FA] text-[#1E4F7A] border-[#CEE0F0]',
                                'siap_diambil', 'selesai' => 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]',
                                default               => 'bg-[#FEF2EE] text-[#9A3412] border-[#F6CEC2]',
                            };
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                            <td class="py-4 px-5 font-bold text-[#1C1917] tabular-nums whitespace-nowrap">
                                {{ $p->no_pesanan }}
                            </td>
                            <td class="py-4 px-5 text-xs text-[#78716C] whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($p->tanggal)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="py-4 px-5 text-right font-extrabold text-[#1C1917] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($p->total, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $badgeClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $p->status_pesanan)) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('pelanggan.invoice', $p->id_pesanan) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#E6E2DA] bg-white hover:border-[#1F4E3D]/40 hover:text-[#1F4E3D] text-xs font-bold text-[#44403C] transition-colors">
                                    Lihat Invoice →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 px-4 text-center">
                                <span class="text-3xl block mb-2">📦</span>
                                <p class="text-sm font-bold text-[#1C1917]">Belum ada riwayat pesanan</p>
                                <p class="text-xs text-[#78716C] mt-1">Mulai belanja kebutuhan harian dari katalog TokCer.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
