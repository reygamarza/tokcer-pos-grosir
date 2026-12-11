<x-app-layout>
    @section('title', 'Stok Opname & Retur Barang')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- KOLOM KIRI: STOK OPNAME (FR-20) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5 h-fit">
            <div>
                <h2 class="text-base font-bold text-slate-800">1. Penyesuaian Stok Opname (FR-20)</h2>
                <p class="text-xs text-slate-500 border-b pb-2">Sesuaikan selisih jumlah fisik barang di gudang dengan catatan sistem.</p>
            </div>

            <form action="{{ route('gudang.opname.store') }}" method="POST" class="space-y-3 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Opname</label>
                        <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required class="w-full rounded-lg border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Pilih Barang</label>
                        <select name="id_barang" required class="w-full rounded-lg border-slate-300">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} (Sistem: {{ $b->stok_saat_ini }} {{ $b->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Hitung Fisik (Satuan Dasar)</label>
                        <input type="number" name="stok_fisik" min="0" placeholder="Contoh: 195" required class="w-full rounded-lg border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Alasan Selisih *</label>
                        <input type="text" name="alasan" placeholder="Contoh: Kemasan sobek / salah hitung" required class="w-full rounded-lg border-slate-300">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 bg-slate-800 text-white font-semibold rounded-lg hover:bg-slate-700">
                    Simpan Penyesuaian Opname
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2 px-3">Tanggal & Barang</th>
                            <th class="py-2 px-3 text-center">Sistem → Fisik</th>
                            <th class="py-2 px-3 text-center">Selisih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($opnames as $op)
                            @foreach($op->detail as $det)
                            <tr>
                                <td class="py-2 px-3">
                                    <div class="font-semibold text-slate-800">{{ $det->barang->nama_barang }}</div>
                                    <div class="text-slate-400">{{ \Carbon\Carbon::parse($op->tanggal)->format('d M Y') }} • {{ $det->alasan }}</div>
                                </td>
                                <td class="py-2 px-3 text-center font-mono">{{ $det->stok_sistem }} → {{ $det->stok_fisik }}</td>
                                <td class="py-2 px-3 text-center font-bold {{ $det->selisih > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $det->selisih > 0 ? '+' : '' }}{{ $det->selisih }}
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-400">Belum ada riwayat opname.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KOLOM KANAN: RETUR BARANG (FR-21) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5 h-fit">
            <div>
                <h2 class="text-base font-bold text-slate-800">2. Pencatatan Retur Barang (FR-21)</h2>
                <p class="text-xs text-slate-500 border-b pb-2">Catat barang retur dari pelanggan (+) atau retur balik ke pemasok (-).</p>
            </div>

            <form action="{{ route('gudang.retur.store') }}" method="POST" class="space-y-3 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Retur *</label>
                        <select name="jenis_retur" required class="w-full rounded-lg border-slate-300">
                            <option value="dari_pelanggan">Retur dari Pelanggan (Stok +)</option>
                            <option value="ke_pemasok">Retur ke Pemasok (Stok -)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Retur</label>
                        <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required class="w-full rounded-lg border-slate-300">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Barang</label>
                        <select name="id_barang" required class="w-full rounded-lg border-slate-300">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} ({{ $b->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Qty Retur</label>
                        <input type="number" name="qty" min="1" placeholder="1" required class="w-full rounded-lg border-slate-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Alasan / Keterangan Retur *</label>
                    <input type="text" name="alasan" placeholder="Contoh: Barang kadaluarsa / cacat pabrik" required class="w-full rounded-lg border-slate-300">
                </div>
                <button type="submit" class="w-full py-2 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">
                    Simpan Transaksi Retur
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2 px-3">Tanggal & Barang</th>
                            <th class="py-2 px-3">Arah Retur</th>
                            <th class="py-2 px-3 text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($returs as $ret)
                            @foreach($ret->detail as $det)
                            <tr>
                                <td class="py-2 px-3">
                                    <div class="font-semibold text-slate-800">{{ $det->barang->nama_barang }}</div>
                                    <div class="text-slate-400">{{ \Carbon\Carbon::parse($ret->tanggal)->format('d M Y') }} • {{ $ret->alasan }}</div>
                                </td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-0.5 rounded {{ $ret->jenis_retur === 'dari_pelanggan' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $ret->jenis_retur === 'dari_pelanggan' ? 'Dari Pelanggan' : 'Ke Pemasok' }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 text-right font-bold">
                                    {{ $ret->jenis_retur === 'dari_pelanggan' ? '+' : '-' }}{{ $det->qty }}
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-400">Belum ada riwayat retur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
