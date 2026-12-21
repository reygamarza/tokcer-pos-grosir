<x-app-layout>
    @section('title', 'Tambah Barang Baru')

    <form action="{{ route('owner.barang.store') }}" method="POST" class="max-w-4xl space-y-6" enctype="multipart/form-data">
        @csrf

        <!-- Bagian 1: Informasi Dasar Barang -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-sm font-extrabold text-[#1C1917]">1. Informasi Dasar & Stok Satuan</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Lengkapi identitas barang, harga pokok, harga eceran, dan stok awal.</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Kode SKU (Opsional)</label>
                    <input type="text" name="kode_sku" value="{{ old('kode_sku') }}" placeholder="Kosongkan agar otomatis (cth: MIN-001)" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                    @error('kode_sku')
                        <p class="text-[#9A3412] text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Kategori *</label>
                    <select name="id_kategori" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Nama Barang *</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Contoh: Kopi Kapal Api Special Mix 24gr" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Satuan Dasar *</label>
                    <input
                        type="text"
                        name="satuan"
                        list="daftar-satuan"
                        value="{{ old('satuan') }}"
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
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Barcode Kemasan Satuan (Scan USB)</label>
                    <input type="text" name="barcode_satuan" value="{{ old('barcode_satuan') }}" placeholder="Scan atau ketik kode barcode..." class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Harga Pokok Pembelian / HPP (Rp) *</label>
                    <input type="number" name="hpp" value="{{ old('hpp') }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Harga Jual Eceran Satuan (Rp) *</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Stok Awal (Satuan Dasar) *</label>
                    <input type="number" name="stok_saat_ini" value="{{ old('stok_saat_ini', 0) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Batas Stok Minimum (Reorder Point) *</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 10) }}" required class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>

                <div class="md:col-span-2 pt-1">
                    <label for="gambar" class="block text-xs font-semibold text-[#57534E] mb-1.5">Gambar Produk (Opsional)</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                        class="block w-full text-xs text-[#78716C] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EAF2EE] file:text-[#1F4E3D] hover:file:bg-[#DCE9E2] cursor-pointer">
                    @error('gambar')
                        <p class="text-[#9A3412] text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bagian 2: Kemasan Grosir (Dus / Pak) -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-sm font-extrabold text-[#1C1917]">2. Kemasan Grosir / Dus (Opsional)</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Isi jika barang ini juga dijual dalam kemasan dus, renceng, atau pak.</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Nama Kemasan (Misal: Dus Isi 120)</label>
                    <input type="text" name="nama_kemasan_2" value="{{ old('nama_kemasan_2') }}" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Isi Konversi ke Satuan Dasar</label>
                    <input type="number" name="isi_kemasan_2" value="{{ old('isi_kemasan_2') }}" placeholder="Contoh: 120" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Harga Jual per Kemasan Ini (Rp)</label>
                    <input type="number" name="harga_kemasan_2" value="{{ old('harga_kemasan_2') }}" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Barcode Dus / Pak</label>
                    <input type="text" name="barcode_kemasan_2" value="{{ old('barcode_kemasan_2') }}" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>
            </div>
        </div>

        <!-- Bagian 3: Aturan Harga Grosir Bertingkat -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-sm font-extrabold text-[#1C1917]">3. Aturan Diskon Kuantitas / Grosir Satuan (Opsional)</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Harga satuan otomatis turun di kasir jika pelanggan membeli minimal jumlah tertentu.</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Minimal Qty Beli (Satuan Dasar)</label>
                    <input type="number" name="grosir_qty_min" value="{{ old('grosir_qty_min') }}" placeholder="Contoh: 10" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Harga Grosir per Satuan (Rp)</label>
                    <input type="number" name="grosir_harga" value="{{ old('grosir_harga') }}" placeholder="Harus lebih murah dari harga eceran" class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-1">
            <a href="{{ route('owner.barang.index') }}" class="px-5 py-2.5 rounded-xl bg-white border border-[#E6E2DA] text-sm font-bold text-[#57534E] hover:bg-[#F4F2ED] hover:text-[#1C1917] transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold shadow-sm transition-all">
                Simpan Data Barang
            </button>
        </div>
    </form>
</x-app-layout>
