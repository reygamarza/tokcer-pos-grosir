<x-app-layout>
    @section('title', 'Kelola Kategori & Data Pemasok')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- BAGIAN KIRI: KATEGORI BARANG (FR-02) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5 h-fit">
            <h2 class="text-base font-bold text-slate-800 border-b pb-2">Kategori Barang (FR-02)</h2>

            <form action="{{ route('owner.kategori.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2 text-sm">
                @csrf
                <input type="text" name="kode_kategori" placeholder="Kode (KAT-05)" required class="sm:w-32 rounded-lg border-slate-300">
                <input type="text" name="nama_kategori" placeholder="Nama Kategori..." required class="flex-1 rounded-lg border-slate-300">
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">+ Tambah</button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3 font-semibold">Kode</th>
                            <th class="py-2.5 px-3 font-semibold">Nama Kategori</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Produk</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($kategoris as $kat)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-xs">{{ $kat->kode_kategori }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $kat->nama_kategori }}</td>
                            <td class="py-2.5 px-3 text-center text-xs">{{ $kat->barang_count }} item</td>
                            <td class="py-2.5 px-3 text-right">
                                <form action="{{ route('owner.kategori.destroy', $kat->id_kategori) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BAGIAN KANAN: DATA PEMASOK (FR-03) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5 h-fit">
            <h2 class="text-base font-bold text-slate-800 border-b pb-2">Data Pemasok / Supplier (FR-03)</h2>

            <form action="{{ route('owner.pemasok.store') }}" method="POST" class="space-y-3 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="nama_pemasok" placeholder="Nama PT / Toko Pemasok *" required class="rounded-lg border-slate-300">
                    <input type="text" name="kontak" placeholder="No. HP / WhatsApp" class="rounded-lg border-slate-300">
                </div>
                <div class="flex gap-2">
                    <input type="text" name="alamat" placeholder="Alamat lengkap pemasok..." class="flex-1 rounded-lg border-slate-300">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">+ Simpan</button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3 font-semibold">Pemasok</th>
                            <th class="py-2.5 px-3 font-semibold">Kontak & Alamat</th>
                            <th class="py-2.5 px-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($pemasoks as $p)
                        <tr class="{{ !$p->status_aktif ? 'opacity-50' : '' }}">
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $p->nama_pemasok }}</td>
                            <td class="py-2.5 px-3 text-xs text-slate-600">
                                <div>{{ $p->kontak ?? '-' }}</div>
                                <div class="text-slate-400">{{ $p->alamat ?? '-' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <form action="{{ route('owner.pemasok.toggle', $p->id_pemasok) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 text-xs rounded-full font-medium {{ $p->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
