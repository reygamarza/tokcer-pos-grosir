<x-app-layout>
    @section('title', 'Kelola Pelanggan & Plafon Kredit (Bon)')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">

        <!-- KOLOM KIRI: FORM TAMBAH PELANGGAN LANGGANAN -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Tambah Pelanggan Langganan</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Daftarkan warung atau pelanggan tetap beserta batas plafon bon.</p>
            </div>

            <form action="{{ route('owner.pelanggan.store') }}" method="POST" class="p-5 sm:p-6 space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Nama Pelanggan / Warung *</label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Contoh: Warung Sembako Mang Ujang"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">No. HP / WhatsApp</label>
                    <input
                        type="text"
                        name="kontak"
                        placeholder="0812..."
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Alamat</label>
                    <input
                        type="text"
                        name="alamat"
                        placeholder="Alamat pelanggan..."
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Izin Transaksi Bon / Kredit *</label>
                    <select
                        name="status_kredit"
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        <option value="diizinkan">Diizinkan Bon</option>
                        <option value="tidak">Tidak Diizinkan (Tunai Saja)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Plafon Batas Kredit (Rp) *</label>
                    <input
                        type="number"
                        name="batas_kredit"
                        value="2000000"
                        min="0"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-bold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all mt-1"
                >
                    + Simpan Pelanggan
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN: DAFTAR PELANGGAN & PLAFON KREDIT -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Daftar Pelanggan & Sisa Plafon Kredit</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Pantau total bon aktif dan sesuaikan batas kredit setiap pelanggan.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $pelanggans->count() }} Pelanggan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">Pelanggan</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Piutang Aktif</th>
                            <th class="py-3.5 px-6">Atur Izin & Plafon Kredit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($pelanggans as $plg)
                            @php $piutang = $plg->totalPiutangAktif(); @endphp
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-[#1C1917]">{{ $plg->nama }}</div>
                                    <div class="text-xs text-[#78716C] mt-0.5">
                                        <span class="tabular-nums">{{ $plg->kontak ?? '-' }}</span>
                                        <span class="mx-1 text-[#D6D1C7]">•</span>
                                        {{ $plg->alamat ?? '-' }}
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <span class="font-extrabold tabular-nums {{ $piutang > 0 ? 'text-[#9A3412]' : 'text-[#78716C]' }}">
                                        Rp {{ number_format($piutang, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    <form action="{{ route('owner.pelanggan.update-kredit', $plg->id_pelanggan) }}" method="POST" class="flex flex-col gap-2 text-xs">
                                        @csrf @method('PATCH')
                                        <div class="flex items-center gap-1.5">
                                            <select
                                                name="status_kredit"
                                                class="rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-xs font-semibold text-[#1C1917] py-1.5 pl-2.5 pr-6 focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                                            >
                                                <option value="diizinkan" {{ $plg->status_kredit === 'diizinkan' ? 'selected' : '' }}>Bisa Bon</option>
                                                <option value="tidak" {{ $plg->status_kredit === 'tidak' ? 'selected' : '' }}>Blokir Bon</option>
                                            </select>
                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 bg-[#1C1917] hover:bg-[#292524] text-white text-xs font-bold rounded-xl transition-colors shrink-0"
                                            >
                                                Update
                                            </button>
                                        </div>
                                        <input
                                            type="number"
                                            name="batas_kredit"
                                            value="{{ (int)$plg->batas_kredit }}"
                                            placeholder="Plafon Rp"
                                            class="w-full max-w-[160px] rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3 py-1.5 text-xs font-bold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                                        >
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-12 px-4 text-center text-xs text-[#A8A29E]">
                                    Belum ada data pelanggan langganan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
