<x-app-layout>
    @section('title', 'Usulan Pembelian Ulang (Reorder)')

    <div class="space-y-6">
        <!-- Peringatan Saran Reorder Otomatis -->
        @if($barangMenipis->isNotEmpty())
            <div class="bg-[#FEFBF3] border border-[#F6DFB7] rounded-2xl p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)]">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-[#D97706] shrink-0"></span>
                    <h3 class="text-sm font-extrabold text-[#9A5B13]">Rekomendasi Sistem: Barang Menyentuh Batas Stok Minimum</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($barangMenipis as $bm)
                        <span class="px-3 py-1.5 text-xs font-semibold rounded-full bg-white border border-[#F6DFB7] text-[#9A5B13] tabular-nums">
                            {{ $bm->nama_barang }}
                            <span class="text-[#D6D1C7] mx-1">•</span>
                            Sisa: <strong>{{ $bm->stok_saat_ini }}</strong> / Min: {{ $bm->stok_minimum }} {{ $bm->satuan }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
            <!-- KOLOM KIRI: BUAT DRAFT USULAN REORDER -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Buat Draft Usulan Reorder</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Draft memerlukan persetujuan manual Owner sebelum dikirim ke pemasok.</p>
                </div>

                <form action="{{ route('gudang.reorder.store') }}" method="POST" class="p-5 sm:p-6 space-y-4 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Pemasok yang Disarankan *</label>
                        <select
                            name="id_pemasok"
                            required
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                            <option value="">-- Pilih Pemasok --</option>
                            @foreach($pemasoks as $p)
                                <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Barang yang Diusulkan *</label>
                        <select
                            name="id_barang"
                            required
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                            <option value="">-- Pilih Barang --</option>
                            @foreach($semuaBarang as $b)
                                <option value="{{ $b->id_barang }}">
                                    {{ $b->nama_barang }} (Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Jumlah Usulan Beli (Satuan Dasar) *</label>
                        <input
                            type="number"
                            name="jumlah_usulan"
                            min="1"
                            placeholder="Contoh: 120"
                            required
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-bold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all mt-1"
                    >
                        + Ajukan Draft Reorder
                    </button>
                </form>
            </div>

            <!-- KOLOM KANAN: DAFTAR USULAN & PERSETUJUAN OWNER -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Daftar Usulan Pembelian Ulang</h2>
                        <p class="text-xs text-[#78716C] mt-0.5">Pemilik Toko (Owner) dapat menyetujui atau menolak draft usulan gudang.</p>
                    </div>
                    <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                        {{ $usulans->total() }} Usulan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3.5 px-6 whitespace-nowrap">Tanggal & Pemasok</th>
                                <th class="py-3.5 px-4">Rincian Usulan</th>
                                <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                                <th class="py-3.5 px-6 text-right whitespace-nowrap">Persetujuan Owner</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($usulans as $u)
                                <tr class="hover:bg-[#FAF9F6]/70 transition-colors align-top">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="font-bold text-[#1C1917]">{{ $u->pemasok->nama_pemasok }}</div>
                                        <div class="text-xs text-[#78716C] mt-0.5 tabular-nums">
                                            {{ \Carbon\Carbon::parse($u->tanggal)->format('d M Y') }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 text-xs space-y-1.5 min-w-[180px]">
                                        @foreach($u->detail as $det)
                                            <div class="text-[#44403C] flex items-baseline gap-1.5 leading-snug">
                                                <span class="text-[#A8A29E]">•</span>
                                                <span>
                                                    {{ $det->barang->nama_barang }}:
                                                    <span class="font-extrabold text-[#1C1917] tabular-nums">{{ $det->jumlah_usulan }} {{ $det->barang->satuan }}</span>
                                                </span>
                                            </div>
                                        @endforeach
                                    </td>

                                    <td class="py-4 px-4 text-center whitespace-nowrap">
                                        @if($u->status === 'draft')
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF6E7] text-[#9A5B13] border border-[#F6DFB7]">
                                                Draft (Menunggu)
                                            </span>
                                        @elseif($u->status === 'disetujui')
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                                ✓ Disetujui
                                            </span>
                                            <div class="text-[10px] text-[#78716C] mt-1">Oleh: {{ $u->penyetuju->name ?? 'Owner' }}</div>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF2EE] text-[#9A3412] border border-[#F6CEC2]">
                                                ✕ Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        @if($u->status === 'draft')
                                            @role('Owner')
                                                <div class="inline-flex items-center gap-2">
                                                    <form action="{{ route('gudang.reorder.keputusan', $u->id_usulan) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="keputusan" value="disetujui">
                                                        <button type="submit" class="px-3 py-1.5 bg-[#1F4E3D] hover:bg-[#183E30] text-white text-xs font-bold rounded-xl shadow-sm transition-colors">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('gudang.reorder.keputusan', $u->id_usulan) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="keputusan" value="ditolak">
                                                        <button type="submit" class="px-3 py-1.5 bg-white border border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE] text-xs font-bold rounded-xl transition-colors">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs font-semibold text-[#A8A29E] italic">Menunggu Owner</span>
                                            @endrole
                                        @else
                                            <span class="text-xs font-semibold text-[#A8A29E]">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-16 px-4 text-center">
                                        <span class="text-3xl block mb-2">📋</span>
                                        <p class="text-sm font-bold text-[#1C1917]">Belum ada draft usulan reorder</p>
                                        <p class="text-xs text-[#78716C] mt-1">Ajukan usulan pembelian ulang barang dari form di samping.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($usulans->hasPages())
                    <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                        {{ $usulans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
