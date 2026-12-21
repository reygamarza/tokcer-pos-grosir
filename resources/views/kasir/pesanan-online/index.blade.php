<x-app-layout>
    @section('title', 'Antrean Pesanan Online Pelanggan')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Daftar Pesanan Masuk dari Katalog Online</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Siapkan barang pesanan yang sudah lunas dibayar via Midtrans lalu tandai siap diambil.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums">
                    {{ $pesanans->total() }} Pesanan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">No. Pesanan & Pemesan</th>
                            <th class="py-3.5 px-5">Daftar Item</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">Total & Pembayaran</th>
                            <th class="py-3.5 px-5 text-center whitespace-nowrap">Status</th>
                            <th class="py-3.5 px-6 text-right whitespace-nowrap">Tindakan Toko</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($pesanans as $p)
                            @php
                                $badge = match($p->status_pesanan) {
                                    'menunggu_pembayaran' => 'bg-[#FEF6E7] text-[#9A5B13] border-[#F6DFB7]',
                                    'diproses'            => 'bg-[#EEF4FA] text-[#1E4F7A] border-[#CEE0F0]',
                                    'siap_diambil'        => 'bg-[#F3EFFA] text-[#5B3B8C] border-[#DDD2F0]',
                                    'selesai'             => 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]',
                                    default               => 'bg-[#FEF2EE] text-[#9A3412] border-[#F6CEC2]',
                                };
                                $isPaid = ($p->pembayaran->status_pembayaran ?? '') === 'berhasil';
                            @endphp
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors align-top">
                                <td class="py-4 px-6">
                                    <div class="font-extrabold text-[#1C1917] tabular-nums whitespace-nowrap">{{ $p->no_pesanan }}</div>
                                    <div class="text-xs font-semibold text-[#44403C] mt-0.5">{{ $p->pelanggan->nama ?? 'Pelanggan' }}</div>
                                    <div class="text-[11px] text-[#78716C] mt-0.5 tabular-nums">
                                        {{ \Carbon\Carbon::parse($p->tanggal)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </div>
                                    @if($p->catatan)
                                        <div class="mt-2 inline-block text-[11px] text-[#9A5B13] bg-[#FEF6E7] border border-[#F6DFB7] px-2.5 py-1 rounded-lg">
                                            Catatan: “{{ $p->catatan }}”
                                        </div>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-xs text-[#44403C] space-y-1.5 min-w-[200px]">
                                    @foreach($p->detail as $det)
                                        <div class="flex items-start gap-1.5 leading-snug">
                                            <span class="font-extrabold text-[#1F4E3D] tabular-nums shrink-0">{{ $det->qty }}×</span>
                                            <span>
                                                <strong class="font-semibold text-[#1C1917]">{{ $det->kemasan->barang->nama_barang }}</strong>
                                                <span class="text-[#78716C]">({{ $det->kemasan->nama_kemasan }})</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="font-extrabold text-[#1C1917] tabular-nums">
                                        Rp {{ number_format($p->total, 0, ',', '.') }}
                                    </div>
                                    <span class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $isPaid ? 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]' : 'bg-[#F4F2ED] text-[#78716C] border-[#E6E2DA]' }}">
                                        {{ strtoupper($p->pembayaran->status_pembayaran ?? 'PENDING') }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $badge }}">
                                        {{ strtoupper(str_replace('_', ' ', $p->status_pesanan)) }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    @if($p->status_pesanan === 'diproses')
                                        <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="siap_diambil">
                                            <button type="submit" class="px-3.5 py-2 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all">
                                                ✓ Tandai Siap Diambil
                                            </button>
                                        </form>
                                    @elseif($p->status_pesanan === 'siap_diambil')
                                        <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="selesai">
                                            <button type="submit" class="px-3.5 py-2 bg-[#2F7A5B] hover:bg-[#246148] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all">
                                                ✓ Pesanan Diambil (Selesai)
                                            </button>
                                        </form>
                                    @elseif($p->status_pesanan === 'menunggu_pembayaran')
                                        <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="batal">
                                            <button type="submit" class="px-3 py-1.5 bg-white border border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE] text-xs font-bold rounded-xl transition-colors">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-semibold text-[#A8A29E]">Tuntas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">📦</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada pesanan online masuk</p>
                                    <p class="text-xs text-[#78716C] mt-1">Pesanan pelanggan dari katalog online akan muncul otomatis di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pesanans->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $pesanans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
