<x-app-layout>
    @section('title', 'Usulan Pembelian Ulang (Reorder Suggestion)')

    <div class="space-y-6">
        <!-- Peringatan Saran Reorder Otomatis (FR-16 & FR-24) -->
        @if($barangMenipis->isNotEmpty())
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                <h3 class="text-sm font-bold text-amber-900 mb-2">⚠️ Rekomendasi Sistem: Barang Menyentuh Batas Stok Minimum</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($barangMenipis as $bm)
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-white border border-amber-300 text-amber-800">
                            {{ $bm->nama_barang }} (Sisa: <strong>{{ $bm->stok_saat_ini }}</strong> / Min: {{ $bm->stok_minimum }} {{ $bm->satuan }})
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- KOLOM KIRI (1/3): BUAT DRAFT USULAN REORDER -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
                <h2 class="text-base font-bold text-slate-800 mb-1">Buat Draft Usulan Reorder</h2>
                <p class="text-xs text-slate-500 border-b pb-3 mb-4">Draft memerlukan persetujuan manual Owner sebelum dikirim ke pemasok (FR-24).</p>

                <form action="{{ route('gudang.reorder.store') }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Pemasok yang Disarankan *</label>
                        <select name="id_pemasok" required class="w-full rounded-lg border-slate-300">
                            <option value="">-- Pilih Pemasok --</option>
                            @foreach($pemasoks as $p)
                                <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Barang yang Diusulkan *</label>
                        <select name="id_barang" required class="w-full rounded-lg border-slate-300">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($semuaBarang as $b)
                                <option value="{{ $b->id_barang }}">
                                    {{ $b->nama_barang }} (Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Jumlah Usulan Beli (Satuan Dasar) *</label>
                        <input type="number" name="jumlah_usulan" min="1" placeholder="Contoh: 120" required class="w-full rounded-lg border-slate-300">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-slate-800 text-white font-semibold rounded-lg hover:bg-slate-700">
                        + Ajukan Draft Reorder
                    </button>
                </form>
            </div>

            <!-- KOLOM KANAN (2/3): DAFTAR USULAN & PERSETUJUAN OWNER -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
                <h2 class="text-base font-bold text-slate-800 mb-1">Daftar Usulan Pembelian Ulang</h2>
                <p class="text-xs text-slate-500 border-b pb-3 mb-4">Pemilik Toko (Owner) dapat menyetujui atau menolak draft usulan gudang.</p>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                                <th class="py-2.5 px-3 font-semibold">Tanggal & Pemasok</th>
                                <th class="py-2.5 px-3 font-semibold">Rincian Usulan</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Status</th>
                                <th class="py-2.5 px-3 text-right">Persetujuan Owner</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($usulans as $u)
                            <tr>
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-slate-800">{{ $u->pemasok->nama_pemasok }}</div>
                                    <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($u->tanggal)->format('d M Y') }}</div>
                                </td>
                                <td class="py-3 px-3 text-xs">
                                    @foreach($u->detail as $det)
                                        <div class="font-medium text-slate-700">
                                            • {{ $det->barang->nama_barang }}: <span class="font-bold">{{ $det->jumlah_usulan }} {{ $det->barang->satuan }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if($u->status === 'draft')
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Draft (Menunggu)</span>
                                    @elseif($u->status === 'disetujui')
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">✓ Disetujui</span>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Oleh: {{ $u->penyetuju->name ?? 'Owner' }}</div>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">✕ Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right">
                                    @if($u->status === 'draft')
                                        @role('Owner')
                                            <div class="inline-flex gap-1.5">
                                                <form action="{{ route('gudang.reorder.keputusan', $u->id_usulan) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="keputusan" value="disetujui">
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white text-xs font-semibold rounded hover:bg-emerald-700">Setujui</button>
                                                </form>
                                                <form action="{{ route('gudang.reorder.keputusan', $u->id_usulan) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="keputusan" value="ditolak">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white text-xs font-semibold rounded hover:bg-rose-700">Tolak</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Menunggu Owner</span>
                                        @endrole
                                    @else
                                        <span class="text-xs text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada draft usulan reorder.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $usulans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
