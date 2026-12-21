<x-app-layout>
    @section('title', 'Master Data Barang & Harga Grosir')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <!-- Header & Action Bar -->
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <form method="GET" action="{{ route('owner.barang.index') }}" class="flex gap-2 w-full sm:w-96">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-[#A8A29E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama barang atau SKU..."
                            class="w-full pl-10 pr-3.5 py-2.5 bg-white rounded-xl border border-[#E6E2DA] text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                    </div>
                    <button type="submit" class="px-4 py-2.5 bg-[#1C1917] hover:bg-[#292524] text-white text-xs font-bold rounded-xl transition-colors shrink-0">
                        Cari
                    </button>
                </form>

                <a href="{{ route('owner.barang.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all whitespace-nowrap">
                    + Tambah Barang Baru
                </a>
            </div>

            <!-- Tabel Data Barang -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">SKU & Barang</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Kemasan & Harga Jual</th>
                            <th class="py-3.5 px-4">Aturan Grosir</th>
                            <th class="py-3.5 px-4">Stok</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($barangs as $item)
                            <tr class="transition-colors align-top {{ !$item->status_aktif ? 'opacity-55 bg-[#F4F2ED]/60' : 'hover:bg-[#FAF9F6]/70' }}">
                                <td class="py-4 px-6">
                                    <span class="text-[11px] font-semibold text-[#78716C] tabular-nums">{{ $item->kode_sku }}</span>
                                    <div class="font-bold text-[#1C1917] mt-0.5 leading-snug">{{ $item->nama_barang }}</div>
                                    <div class="text-xs text-[#78716C] mt-0.5 tabular-nums">
                                        HPP: Rp {{ number_format($item->hpp, 0, ',', '.') }} / {{$item->satuan }}
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-[#F1EFEA] text-[#57534E]">
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 space-y-1.5 min-w-[190px]">
                                    @foreach($item->kemasan as $kms)
                                        <div class="text-xs leading-snug">
                                            <span class="font-semibold text-[#44403C]">{{ $kms->nama_kemasan }}:</span>
                                            <span class="text-[#1F4E3D] font-extrabold tabular-nums">Rp {{ number_format($kms->harga_jual, 0, ',', '.') }}</span>
                                            @if($kms->kode_barcode)
                                                <span class="text-[#A8A29E] tabular-nums ml-0.5">[{{ $kms->kode_barcode }}]</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </td>

                                <td class="py-4 px-4 space-y-1.5">
                                    @forelse($item->aturanGrosir as $grs)
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-semibold rounded-md bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6] tabular-nums whitespace-nowrap">
                                            Min {{ $grs->qty_minimum }} {{$grs->kemasan->nama_kemasan ?? $item->satuan }} → Rp {{ number_format($grs->harga_grosir, 0, ',', '.') }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-[#A8A29E]">- Tidak ada -</span>
                                    @endforelse
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($item->stok_saat_ini <= $item->stok_minimum)
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF2EE] text-[#9A3412] border border-[#F6CEC2] tabular-nums">
                                            {{ $item->stok_saat_ini }} {{ $item->satuan }} (Min: {{$item->stok_minimum }})
                                        </span>
                                    @else
                                        <span class="font-bold text-[#1C1917] tabular-nums">{{ $item->stok_saat_ini }} {{$item->satuan }}</span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('owner.barang.edit', $item->id_barang) }}" class="px-3 py-1.5 bg-white border border-[#E6E2DA] hover:border-[#1F4E3D]/40 hover:text-[#1F4E3D] text-[#44403C] text-xs font-bold rounded-xl transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('owner.barang.destroy', $item->id_barang) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-white border text-xs font-bold rounded-xl transition-colors {{ $item->status_aktif ? 'border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE]' : 'border-[#CBE0D6] text-[#1F4E3D] hover:bg-[#EAF2EE]' }}">
                                                {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">📦</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada data barang</p>
                                    <p class="text-xs text-[#78716C] mt-1">Klik tombol <strong>+ Tambah Barang Baru</strong> untuk mulai mengisi katalog.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($barangs->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $barangs->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
