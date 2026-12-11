<x-app-layout>
    @section('title', 'Edit Barang & Aturan Grosir')

    <form action="{{ route('owner.barang.update', $barang->id_barang) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-base font-bold text-slate-800">1. Edit Informasi Dasar Barang</h2>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="status_aktif" value="1" {{ $barang->status_aktif ? 'checked' : '' }} class="rounded text-emerald-600">
                    Produk Aktif Dijual
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kode SKU *</label>
                    <input type="text" name="kode_sku" value="{{ old('kode_sku', $barang->kode_sku) }}" required class="w-full rounded-lg border-slate-300">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Nama Barang *</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kategori *</label>
                    <select name="id_kategori" required class="w-full rounded-lg border-slate-300">
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ $barang->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Satuan Dasar *</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Harga Modal / HPP (Rp) *</label>
                    <input type="number" name="hpp" value="{{ old('hpp', (int)$barang->hpp) }}" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Batas Stok Minimum *</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block font-medium text-slate-500 mb-1">Stok Saat Ini (Ubah via Opname)</label>
                    <input type="text" value="{{ $barang->stok_saat_ini }} {{ $barang->satuan }}" disabled class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4 border-b pb-2">2. Edit Kemasan & Harga Grosir</h2>
            <div class="space-y-4">
                @foreach($barang->kemasan as $kms)
                    @php $grosir = $kms->aturanGrosir->first(); @endphp
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 grid grid-cols-1 md:grid-cols-6 gap-3 text-sm">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Nama Kemasan</label>
                            <input type="text" name="kemasan[{{ $kms->id_kemasan }}][nama_kemasan]" value="{{ $kms->nama_kemasan }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Barcode</label>
                            <input type="text" name="kemasan[{{ $kms->id_kemasan }}][kode_barcode]" value="{{ $kms->kode_barcode }}" class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Isi ({{ $barang->satuan }})</label>
                            <input type="number" min="1" name="kemasan[{{ $kms->id_kemasan }}][isi_per_kemasan]" value="{{ $kms->isi_per_kemasan }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Harga Eceran (Rp)</label>
                            <input type="number" name="kemasan[{{ $kms->id_kemasan }}][harga_jual]" value="{{ (int)$kms->harga_jual }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-emerald-700 mb-1">Min. Qty Grosir</label>
                            <input type="number" min="2" name="kemasan[{{ $kms->id_kemasan }}][qty_minimum]" value="{{ $grosir?->qty_minimum }}" placeholder="Kosong = non-grosir" class="w-full rounded-lg border-emerald-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-emerald-700 mb-1">Harga Grosir (Rp)</label>
                            <input type="number" name="kemasan[{{ $kms->id_kemasan }}][harga_grosir]" value="{{ $grosir ? (int)$grosir->harga_grosir : '' }}" class="w-full rounded-lg border-emerald-300">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('owner.barang.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">Simpan Perubahan</button>
        </div>
    </form>
</x-app-layout>
