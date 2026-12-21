<x-app-layout>
    @section('title', 'Riwayat Transaksi Kasir & Pembatalan (Void)')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Riwayat Nota Penjualan Kasir</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Cetak ulang struk thermal atau lakukan pembatalan transaksi (Void) khusus Owner.</p>
                </div>
                <a href="{{ route('kasir.pos') }}" class="self-start sm:self-auto px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all whitespace-nowrap">
                    ← Kembali ke Mesin Kasir
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">No. Nota & Waktu</th>
                            <th class="py-3.5 px-5">Kasir & Pelanggan</th>
                            <th class="py-3.5 px-5">Metode</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">Total</th>
                            <th class="py-3.5 px-5 text-center whitespace-nowrap">Status</th>
                            <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($penjualans as $trx)
                            @php
                                $isBatal = $trx->status === 'batal';
                                $metodeBadge = match($trx->metode_pembayaran) {
                                    'tunai'     => 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]',
                                    'tempo'     => 'bg-[#FEF6E7] text-[#9A5B13] border-[#F6DFB7]',
                                    default     => 'bg-[#EEF4FA] text-[#1E4F7A] border-[#CEE0F0]',
                                };
                            @endphp
                            <tr class="transition-colors {{ $isBatal ? 'bg-[#FEF2EE]/40 opacity-70' : 'hover:bg-[#FAF9F6]/70' }}">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-extrabold text-[#1C1917] tabular-nums {{ $isBatal ? 'line-through text-[#78716C]' : '' }}">
                                        {{ $trx->no_transaksi }}
                                    </div>
                                    <div class="text-[11px] text-[#78716C] mt-0.5 tabular-nums">
                                        {{ \Carbon\Carbon::parse($trx->tanggal)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-xs">
                                    <div class="font-semibold text-[#1C1917]">Kasir: {{ $trx->kasir->name ?? '-' }}</div>
                                    <div class="text-[#78716C] mt-0.5">Pembeli: {{ $trx->pelanggan->nama ?? 'Umum' }}</div>
                                </td>

                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide border {{ $metodeBadge }}">
                                        {{ str_replace('_', ' ', $trx->metode_pembayaran) }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-right font-extrabold tabular-nums whitespace-nowrap {{ $isBatal ? 'text-[#78716C] line-through' : 'text-[#1C1917]' }}">
                                    Rp {{ number_format($trx->total, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    @if($trx->status === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                            SELESAI
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF2EE] text-[#9A3412] border border-[#F6CEC2]">
                                            DIBATALKAN
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('kasir.struk', $trx->id_penjualan) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-[#E6E2DA] hover:border-[#1F4E3D]/40 hover:text-[#1F4E3D] text-[#44403C] text-xs font-bold rounded-xl transition-colors">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6v-6z"/>
                                            </svg>
                                            <span>Struk</span>
                                        </a>

                                        @if($trx->status === 'selesai')
                                            @role('Owner')
                                                <form action="{{ route('kasir.riwayat.void', $trx->id_penjualan) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan nota {{ $trx->no_transaksi }}? Stok barang akan dikembalikan otomatis ke gudang.')">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 bg-white border border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE] text-xs font-bold rounded-xl transition-colors">
                                                        Void
                                                    </button>
                                                </form>
                                            @endrole
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">🧾</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada riwayat transaksi kasir</p>
                                    <p class="text-xs text-[#78716C] mt-1">Nota penjualan dari POS Kasir Digital akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($penjualans->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $penjualans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
