<x-app-layout>
    @section('title', 'Stok Opname & Retur Barang')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 items-start">

        <!-- KOLOM KIRI: STOK OPNAME -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">1. Penyesuaian Stok Opname</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Sesuaikan selisih jumlah fisik barang di gudang dengan catatan sistem.</p>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <form action="{{ route('gudang.opname.store') }}" method="POST" class="space-y-3.5 text-sm bg-[#FAF9F6] p-4 rounded-2xl border border-[#ECE8E1]">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Tanggal Opname</label>
                            <input
                                type="date"
                                name="tanggal"
                                value="{{ now()->toDateString() }}"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Pilih Barang</label>
                            <select
                                name="id_barang"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-medium text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} (Sistem: {{ $b->stok_saat_ini }} {{ $b->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Jumlah Hitung Fisik (Satuan Dasar)</label>
                            <input
                                type="number"
                                name="stok_fisik"
                                min="0"
                                placeholder="Contoh: 195"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-bold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Alasan Selisih *</label>
                            <input
                                type="text"
                                name="alasan"
                                placeholder="Contoh: Kemasan sobek / salah hitung"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 bg-[#1C1917] hover:bg-[#292524] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all"
                    >
                        Simpan Penyesuaian Opname
                    </button>
                </form>

                <div class="overflow-x-auto -mx-5 sm:-mx-6">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-y border-[#ECE8E1] text-[10px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-5 sm:px-6">Tanggal & Barang</th>
                                <th class="py-3 px-3 text-center whitespace-nowrap">Sistem → Fisik</th>
                                <th class="py-3 px-5 sm:px-6 text-center whitespace-nowrap">Selisih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($opnames as $op)
                                @foreach($op->detail as $det)
                                    <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                        <td class="py-3 px-5 sm:px-6">
                                            <div class="font-bold text-[#1C1917]">{{ $det->barang->nama_barang }}</div>
                                            <div class="text-[11px] text-[#78716C] mt-0.5 tabular-nums">
                                                {{ \Carbon\Carbon::parse($op->tanggal)->format('d M Y') }}
                                                <span class="mx-1 text-[#D6D1C7]">•</span>
                                                {{ $det->alasan }}
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center whitespace-nowrap tabular-nums text-[#78716C]">
                                            {{ $det->stok_sistem }} <span class="mx-0.5 text-[#A8A29E]">→</span> <span class="font-bold text-[#1C1917]">{{ $det->stok_fisik }}</span>
                                        </td>
                                        <td class="py-3 px-5 sm:px-6 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-extrabold border tabular-nums {{ $det->selisih > 0 ? 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]' : 'bg-[#FEF2EE] text-[#9A3412] border-[#F6CEC2]' }}">
                                                {{ $det->selisih > 0 ? '+' : '' }}{{ $det->selisih }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-center text-xs text-[#A8A29E]">Belum ada riwayat opname.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: RETUR BARANG -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">2. Pencatatan Retur Barang</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Catat barang retur dari pelanggan (+) atau retur balik ke pemasok (-).</p>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <form action="{{ route('gudang.retur.store') }}" method="POST" class="space-y-3.5 text-sm bg-[#FAF9F6] p-4 rounded-2xl border border-[#ECE8E1]">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Jenis Retur *</label>
                            <select
                                name="jenis_retur"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-medium text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >
                                <option value="dari_pelanggan">Retur dari Pelanggan (Stok +)</option>
                                <option value="ke_pemasok">Retur ke Pemasok (Stok -)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Tanggal Retur</label>
                            <input
                                type="date"
                                name="tanggal"
                                value="{{ now()->toDateString() }}"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Barang</label>
                            <select
                                name="id_barang"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-medium text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} ({{ $b->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Qty Retur</label>
                            <input
                                type="number"
                                name="qty"
                                min="1"
                                placeholder="1"
                                required
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-bold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Alasan / Keterangan Retur *</label>
                        <input
                            type="text"
                            name="alasan"
                            placeholder="Contoh: Barang kadaluarsa / cacat pabrik"
                            required
                            class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all"
                    >
                        Simpan Transaksi Retur
                    </button>
                </form>

                <div class="overflow-x-auto -mx-5 sm:-mx-6">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-y border-[#ECE8E1] text-[10px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-5 sm:px-6">Tanggal & Barang</th>
                                <th class="py-3 px-3 whitespace-nowrap">Arah Retur</th>
                                <th class="py-3 px-5 sm:px-6 text-right whitespace-nowrap">Qty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($returs as $ret)
                                @foreach($ret->detail as $det)
                                    <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                        <td class="py-3 px-5 sm:px-6">
                                            <div class="font-bold text-[#1C1917]">{{ $det->barang->nama_barang }}</div>
                                            <div class="text-[11px] text-[#78716C] mt-0.5 tabular-nums">
                                                {{ \Carbon\Carbon::parse($ret->tanggal)->format('d M Y') }}
                                                <span class="mx-1 text-[#D6D1C7]">•</span>
                                                {{ $ret->alasan }}
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $ret->jenis_retur === 'dari_pelanggan' ? 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]' : 'bg-[#FEF6E7] text-[#9A5B13] border-[#F6DFB7]' }}">
                                                {{ $ret->jenis_retur === 'dari_pelanggan' ? 'Dari Pelanggan' : 'Ke Pemasok' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-5 sm:px-6 text-right font-extrabold tabular-nums whitespace-nowrap {{ $ret->jenis_retur === 'dari_pelanggan' ? 'text-[#1F4E3D]' : 'text-[#9A3412]' }}">
                                            {{ $ret->jenis_retur === 'dari_pelanggan' ? '+' : '-' }}{{ $det->qty }}
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-center text-xs text-[#A8A29E]">Belum ada riwayat retur.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
