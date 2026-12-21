<x-app-layout>
    @section('title', 'Kelola Kategori & Data Pemasok')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 items-start">

        <!-- BAGIAN KIRI: KATEGORI BARANG -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Kategori Barang</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Kelompokkan produk agar mudah dicari di kasir & katalog.</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $kategoris->count() }}
                </span>
            </div>

            <div class="p-5 space-y-5">
                <form action="{{ route('owner.kategori.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5 text-sm">
                    @csrf
                    <input
                        type="text"
                        name="kode_kategori"
                        value="{{ old('kode_kategori') }}"
                        placeholder="Auto (KAT-XX)"
                        class="sm:w-32 rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >
                    <input
                        type="text"
                        name="nama_kategori"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Nama Kategori..."
                        required
                        class="flex-1 rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                    <button
                        type="submit"
                        class="px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all shrink-0"
                    >
                        + Tambah
                    </button>
                </form>

                <div class="overflow-x-auto -mx-5">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-y border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-5">Kode</th>
                                <th class="py-3 px-4">Nama Kategori</th>
                                <th class="py-3 px-4 text-center">Produk</th>
                                <th class="py-3 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($kategoris as $kat)
                                <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                    <td class="py-3 px-5 text-xs font-semibold text-[#78716C] tabular-nums whitespace-nowrap">
                                        {{ $kat->kode_kategori }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-[#1C1917]">
                                        {{ $kat->nama_kategori }}
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-[11px] font-semibold tabular-nums">
                                            {{ $kat->barang_count }} item
                                        </span>
                                    </td>
                                    <td class="py-3 px-5 text-right whitespace-nowrap">
                                        <form action="{{ route('owner.kategori.destroy', $kat->id_kategori) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-white border border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE] text-xs font-bold transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-xs text-[#A8A29E]">Belum ada kategori barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- BAGIAN KANAN: DATA PEMASOK -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Data Pemasok / Supplier</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Kelola daftar distributor & kontak untuk pemesanan ulang stok.</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $pemasoks->count() }}
                </span>
            </div>

            <div class="p-5 space-y-5">
                <form action="{{ route('owner.pemasok.store') }}" method="POST" class="space-y-3 text-sm bg-[#FAF9F6] p-4 rounded-2xl border border-[#ECE8E1]">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <input
                            type="text"
                            name="nama_pemasok"
                            placeholder="Nama PT / Toko Pemasok *"
                            required
                            class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                        <input
                            type="text"
                            name="kontak"
                            placeholder="No. HP / WhatsApp"
                            class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            type="text"
                            name="alamat"
                            placeholder="Alamat lengkap pemasok..."
                            class="flex-1 rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                        <button
                            type="submit"
                            class="px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all shrink-0"
                        >
                            + Simpan
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto -mx-5">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-y border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-5">Pemasok</th>
                                <th class="py-3 px-4">Kontak & Alamat</th>
                                <th class="py-3 px-5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($pemasoks as $p)
                                <tr class="transition-colors {{ !$p->status_aktif ? 'opacity-55 bg-[#F4F2ED]/60' : 'hover:bg-[#FAF9F6]/70' }}">
                                    <td class="py-3.5 px-5 font-bold text-[#1C1917]">
                                        {{ $p->nama_pemasok }}
                                    </td>
                                    <td class="py-3.5 px-4 text-xs">
                                        <div class="font-semibold text-[#44403C] tabular-nums">{{ $p->kontak ?? '-' }}</div>
                                        <div class="text-[#78716C] mt-0.5">{{ $p->alamat ?? '-' }}</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <form action="{{ route('owner.pemasok.toggle', $p->id_pemasok) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3 py-1 text-[11px] font-bold rounded-full border transition-colors {{ $p->status_aktif ? 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6] hover:bg-[#DCE9E2]' : 'bg-[#F4F2ED] text-[#78716C] border-[#E6E2DA] hover:bg-[#ECE8E1]' }}">
                                                {{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-center text-xs text-[#A8A29E]">Belum ada data pemasok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
