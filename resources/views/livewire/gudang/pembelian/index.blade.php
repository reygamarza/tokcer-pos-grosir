<x-app-layout>
    @section('title', 'Riwayat Pembelian & Penerimaan Barang')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Daftar Faktur Pembelian Pemasok</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Setiap faktur otomatis menambah stok satuan dasar gudang.</p>
                </div>
                <a href="{{ route('gudang.pembelian.create') }}" class="self-start sm:self-auto px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all whitespace-nowrap">
                    + Catat Pembelian Baru
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6 whitespace-nowrap">No. Faktur & Tanggal</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Pemasok</th>
                            <th class="py-3.5 px-4">Rincian Barang Masuk</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Total Faktur</th>
                            <th class="py-3.5 px-6 text-center whitespace-nowrap">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($pembelians as $pb)
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors align-top">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-extrabold text-[#1C1917] tabular-nums">{{ $pb->no_faktur }}</div>
                                    <div class="text-xs text-[#78716C] mt-0.5 tabular-nums">
                                        {{ \Carbon\Carbon::parse($pb->tanggal)->format('d M Y') }}
                                        <span class="mx-1 text-[#D6D1C7]">•</span>
                                        Oleh: {{ $pb->pengguna->name }}
                                    </div>
                                </td>

                                <td class="py-4 px-4 font-bold text-[#1C1917] whitespace-nowrap">
                                    {{ $pb->pemasok->nama_pemasok }}
                                </td>

                                <td class="py-4 px-4 space-y-1.5 min-w-[200px]">
                                    @foreach($pb->detail as $det)
                                        <div class="text-xs text-[#44403C] flex items-baseline gap-1.5 leading-snug">
                                            <span class="text-[#A8A29E]">•</span>
                                            <span>
                                                {{ $det->barang->nama_barang }}:
                                                <span class="font-extrabold text-[#1F4E3D] tabular-nums">+{{ $det->qty }} {{ $det->barang->satuan }}</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </td>

                                <td class="py-4 px-4 text-right font-extrabold text-[#1C1917] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($pb->total, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-6 text-center whitespace-nowrap">
                                    @if($pb->status_pembayaran === 'lunas')
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF6E7] text-[#9A5B13] border border-[#F6DFB7] tabular-nums">
                                            Tempo (JT: {{ \Carbon\Carbon::parse($pb->tanggal_jatuh_tempo)->format('d/m/Y') }})
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">🚚</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada riwayat pembelian barang</p>
                                    <p class="text-xs text-[#78716C] mt-1">Klik tombol <strong>+ Catat Pembelian Baru</strong> untuk memasukkan faktur dari pemasok.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pembelians->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $pembelians->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
