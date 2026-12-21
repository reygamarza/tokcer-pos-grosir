<x-app-layout>
    @section('title', 'Edit Barang & Aturan Grosir')

    <form action="{{ route('owner.barang.update', $barang->id_barang) }}" method="POST" class="max-w-5xl space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Bagian 1: Edit Informasi Dasar Barang -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-extrabold text-[#1C1917]">1. Edit Informasi Dasar Barang</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Perbarui identitas produk, harga modal, atau batas minimum stok.</p>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#1F4E3D] bg-[#EAF2EE] border border-[#CBE0D6] px-3 py-1.5 rounded-full cursor-pointer self-start sm:self-auto">
                    <input type="checkbox" name="status_aktif" value="1" {{ $barang->status_aktif ? 'checked' : '' }} class="rounded border-[#1F4E3D]/40 text-[#1F4E3D] focus:ring-[#1F4E3D]/20">
                    Produk Aktif Dijual
                </label>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Kode SKU *</label>
                    <input type="text" name="kode_sku" value="{{ old('kode_sku', $barang->kode_sku) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Nama Barang *</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Kategori *</label>
                    <select name="id_kategori" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ $barang->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Satuan Dasar *</label>
                    <input
                        type="text"
                        name="satuan"
                        list="daftar-satuan"
                        value="{{ old('satuan', $barang->satuan) }}"
                        placeholder="Pilih atau ketik satuan..."
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                    <datalist id="daftar-satuan">
                        <option value="pcs">
                        <option value="sachet">
                        <option value="bungkus">
                        <option value="botol">
                        <option value="kaleng">
                        <option value="kotak">
                        <option value="pack">
                        <option value="renceng">
                        <option value="dus">
                        <option value="kg">
                        <option value="gram">
                        <option value="liter">
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Harga Modal / HPP (Rp) *</label>
                    <input type="number" name="hpp" value="{{ old('hpp', (int)$barang->hpp) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Batas Stok Minimum *</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#78716C] mb-1.5">Stok Saat Ini (Ubah via Opname)</label>
                    <input type="text" value="{{ $barang->stok_saat_ini }} {{ $barang->satuan }}" disabled class="w-full rounded-xl border border-[#ECE8E1] bg-[#F4F2ED] px-3.5 py-2.5 text-sm font-semibold text-[#78716C] tabular-nums">
                </div>

                <div class="md:col-span-3 pt-1">
                    <label for="gambar" class="block text-xs font-semibold text-[#57534E] mb-1.5">Gambar Produk</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        @if ($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}"
                                class="h-20 w-20 object-cover rounded-xl border border-[#E6E2DA] shrink-0">
                        @endif
                        <div class="space-y-1">
                            <input type="file" name="gambar" id="gambar" accept="image/*"
                                class="block w-full text-xs text-[#78716C] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EAF2EE] file:text-[#1F4E3D] hover:file:bg-[#DCE9E2] cursor-pointer">
                            <p class="text-[11px] text-[#A8A29E]">Kosongkan jika tidak ingin mengganti gambar.</p>
                        </div>
                    </div>
                    @error('gambar')
                        <p class="text-[#9A3412] text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bagian 2: Edit Kemasan & Harga Grosir -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-sm font-extrabold text-[#1C1917]">2. Edit Kemasan & Harga Grosir</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Atur harga eceran dan syarat harga grosir untuk setiap varian kemasan.</p>
            </div>

            <div class="p-6 space-y-4">
                @foreach($barang->kemasan as $kms)
                    @php $grosir = $kms->aturanGrosir->first(); @endphp
                    <div class="p-4 rounded-2xl bg-[#FAF9F6] border border-[#ECE8E1] grid grid-cols-1 md:grid-cols-6 gap-3 text-sm">
                        <div>
                            <label class="block text-[11px] font-bold text-[#57534E] mb-1">Nama Kemasan</label>
                            <input type="text" name="kemasan[{{ $kms->id_kemasan }}][nama_kemasan]" value="{{ $kms->nama_kemasan }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3 py-2 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#57534E] mb-1">Barcode</label>
                            <input type="text" name="kemasan[{{ $kms->id_kemasan }}][kode_barcode]" value="{{ $kms->kode_barcode }}" class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3 py-2 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#57534E] mb-1">Isi ({{ $barang->satuan }})</label>
                            <input type="number" min="1" name="kemasan[{{ $kms->id_kemasan }}][isi_per_kemasan]" value="{{ $kms->isi_per_kemasan }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3 py-2 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#57534E] mb-1">Harga Eceran (Rp)</label>
                            <input type="number" name="kemasan[{{ $kms->id_kemasan }}][harga_jual]" value="{{ (int)$kms->harga_jual }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3 py-2 text-xs font-bold text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#1F4E3D] mb-1">Min. Qty Grosir</label>
                            <input type="number" min="2" name="kemasan[{{ $kms->id_kemasan }}][qty_minimum]" value="{{ $grosir?->qty_minimum }}" placeholder="Kosong = non-grosir" class="w-full rounded-xl border border-[#CBE0D6] bg-white px-3 py-2 text-xs text-[#1F4E3D] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#1F4E3D] mb-1">Harga Grosir (Rp)</label>
                            <input type="number" name="kemasan[{{ $kms->id_kemasan }}][harga_grosir]" value="{{ $grosir ? (int)$grosir->harga_grosir : '' }}" class="w-full rounded-xl border border-[#CBE0D6] bg-white px-3 py-2 text-xs font-bold text-[#1F4E3D] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-1">
            <a href="{{ route('owner.barang.index') }}" class="px-5 py-2.5 rounded-xl bg-white border border-[#E6E2DA] text-sm font-bold text-[#57534E] hover:bg-[#F4F2ED] hover:text-[#1C1917] transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold shadow-sm transition-all">
                Simpan Perubahan
            </button>
        </div>
    </form>
</x-app-layout>
