<x-app-layout>
    @section('title', 'Kartu Riwayat Mutasi Stok')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <!-- Header & Filter Arah Mutasi -->
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Log Pergerakan Stok Real-Time</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Rekam jejak otomatis setiap barang masuk dan keluar dalam satuan dasar.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <a href="{{ route('gudang.mutasi.index') }}" class="px-3.5 py-2 rounded-xl border font-bold transition-colors {{ !request('arah') ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#57534E] border-[#E6E2DA] hover:bg-[#F4F2ED] hover:text-[#1C1917]' }}">
                        Semua
                    </a>
                    <a href="{{ route('gudang.mutasi.index', ['arah' => 'masuk']) }}" class="px-3.5 py-2 rounded-xl border font-bold transition-colors {{ request('arah') === 'masuk' ? 'bg-[#1F4E3D] text-white border-[#1F4E3D] shadow-sm' : 'bg-white text-[#1F4E3D] border-[#CBE0D6] hover:bg-[#EAF2EE]' }}">
                        Stok Masuk (+)
                    </a>
                    <a href="{{ route('gudang.mutasi.index', ['arah' => 'keluar']) }}" class="px-3.5 py-2 rounded-xl border font-bold transition-colors {{ request('arah') === 'keluar' ? 'bg-[#9A3412] text-white border-[#9A3412] shadow-sm' : 'bg-white text-[#9A3412] border-[#F6CEC2] hover:bg-[#FEF2EE]' }}">
                        Stok Keluar (-)
                    </a>
                </div>
            </div>

            <!-- Tabel Mutasi Stok -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6 whitespace-nowrap">Waktu</th>
                            <th class="py-3.5 px-4">Barang</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Sumber Transaksi</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Perubahan</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Stok Sebelum → Sesudah</th>
                            <th class="py-3.5 px-6 whitespace-nowrap">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($mutasis as $m)
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                <td class="py-3.5 px-6 text-xs text-[#78716C] whitespace-nowrap tabular-nums">
                                    {{ \Carbon\Carbon::parse($m->waktu)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB
                                </td>

                                <td class="py-3.5 px-4 font-bold text-[#1C1917]">
                                    {{ $m->barang->nama_barang }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide rounded-md bg-[#F1EFEA] text-[#57534E] border border-[#E6E2DA] tabular-nums">
                                        {{ str_replace('_', ' ', $m->jenis_transaksi) }} #{{ $m->id_referensi }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($m->arah === 'masuk')
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-extrabold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6] tabular-nums">
                                            +{{ $m->qty }} {{ $m->barang->satuan }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-extrabold rounded-full bg-[#FEF2EE] text-[#9A3412] border border-[#F6CEC2] tabular-nums">
                                            -{{ $m->qty }} {{ $m->barang->satuan }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center text-xs whitespace-nowrap tabular-nums text-[#78716C]">
                                    {{ $m->stok_sebelum }}
                                    <span class="mx-1 text-[#A8A29E]">→</span>
                                    <span class="font-extrabold text-[#1C1917]">{{ $m->stok_sesudah }}</span>
                                </td>

                                <td class="py-3.5 px-6 text-xs font-semibold text-[#44403C] whitespace-nowrap">
                                    {{ $m->pengguna->name }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">📊</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada catatan mutasi stok</p>
                                    <p class="text-xs text-[#78716C] mt-1">Setiap pergerakan stok masuk dan keluar akan tercatat otomatis di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($mutasis->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $mutasis->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
