<div>
    @section('title', 'Catat Pembelian / Kulakan Stok Masuk')

    @if(session('error_pembelian'))
        <div class="mb-5 p-4 rounded-2xl bg-[#FEF2EE] border border-[#F6CEC2] text-[#9A3412] text-sm font-medium flex items-start gap-2.5">
            <span class="shrink-0">⚠️</span>
            <span>{{ session('error_pembelian') }}</span>
        </div>
    @endif

    <form wire:submit.prevent="simpanPembelian" class="space-y-6">
        <!-- Header Faktur Pemasok -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">1. Informasi Faktur Pemasok</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Masukkan nomor faktur, pemasok, tanggal, dan status pembayaran kulakan.</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">No. Faktur / Nota Supplier *</label>
                    <input
                        type="text"
                        wire:model="no_faktur"
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >
                    @error('no_faktur')
                        <span class="text-xs text-[#9A3412] font-medium block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Pemasok (Supplier) *</label>
                    <select
                        wire:model="id_pemasok"
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach($pemasoks as $p)
                            <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                        @endforeach
                    </select>
                    @error('id_pemasok')
                        <span class="text-xs text-[#9A3412] font-medium block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Tanggal Pembelian *</label>
                    <input
                        type="date"
                        wire:model="tanggal"
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Status Pembayaran *</label>
                    <select
                        wire:model.live="status_pembayaran"
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        <option value="lunas">Tunai / Lunas</option>
                        <option value="belum_lunas">Kredit / Tempo (Utang Usaha)</option>
                    </select>
                </div>

                @if($status_pembayaran === 'belum_lunas')
                    <div>
                        <label class="block text-xs font-semibold text-[#9A5B13] mb-1.5">Tanggal Jatuh Tempo *</label>
                        <input
                            type="date"
                            wire:model="tanggal_jatuh_tempo"
                            class="w-full rounded-xl border border-[#F6DFB7] bg-[#FEFBF3] px-3.5 py-2.5 text-sm font-semibold text-[#9A5B13] focus:bg-white focus:border-[#9A5B13] focus:ring-2 focus:ring-[#9A5B13]/15 tabular-nums"
                        >
                        @error('tanggal_jatuh_tempo')
                            <span class="text-xs text-[#9A3412] font-medium block mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                @endif
            </div>
        </div>

        <!-- Rincian Barang yang Dibeli -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">2. Daftar Barang Masuk</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Pilih kemasan (Dus/Pcs), sistem otomatis mengonversi ke satuan dasar stok gudang.</p>
                </div>
                <button
                    type="button"
                    wire:click="tambahBaris"
                    class="self-start sm:self-auto px-4 py-2 bg-[#1C1917] hover:bg-[#292524] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all whitespace-nowrap"
                >
                    + Tambah Baris Barang
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">Barang & Kemasan Kulakan</th>
                            <th class="py-3.5 px-3 w-28 text-center">Qty Beli</th>
                            <th class="py-3.5 px-3 w-48 text-right">Harga Beli / Kemasan</th>
                            <th class="py-3.5 px-4 w-44 text-right">Subtotal</th>
                            <th class="py-3.5 px-4 w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @foreach($items as $index => $item)
                            <tr class="hover:bg-[#FAF9F6]/50 transition-colors">
                                <td class="py-3.5 px-6">
                                    <select
                                        wire:model.live="items.{{ $index }}.id_kemasan"
                                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-medium text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                                    >
                                        <option value="">-- Pilih Barang & Kemasan --</option>
                                        @foreach($kemasans as $kms)
                                            <option value="{{ $kms->id_kemasan }}">
                                                {{ $kms->barang->nama_barang }} — [{{ $kms->nama_kemasan }} | Isi {{ $kms->isi_per_kemasan }} {{ $kms->barang->satuan }}]
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("items.{$index}.id_kemasan")
                                        <span class="text-xs text-[#9A3412] font-medium block mt-1">{{ $message }}</span>
                                    @enderror
                                </td>

                                <td class="py-3.5 px-3">
                                    <input
                                        type="number"
                                        min="1"
                                        wire:model.live="items.{{ $index }}.qty"
                                        class="w-full text-center rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3 py-2.5 text-sm font-bold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                                    >
                                </td>

                                <td class="py-3.5 px-3">
                                    <input
                                        type="number"
                                        min="0"
                                        wire:model.live="items.{{ $index }}.harga_beli_kemasan"
                                        class="w-full text-right rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                                    >
                                </td>

                                <td class="py-3.5 px-4 text-right font-extrabold text-[#1C1917] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float)($item['qty'] ?? 0) * (float)($item['harga_beli_kemasan'] ?? 0), 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    @if(count($items) > 1)
                                        <button
                                            type="button"
                                            wire:click="hapusBaris({{ $index }})"
                                            class="w-7 h-7 rounded-lg text-[#A8A29E] hover:bg-[#FEF2EE] hover:text-[#9A3412] font-bold text-xs transition-colors inline-flex items-center justify-center"
                                            title="Hapus baris"
                                        >
                                            ✕
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-[#FAF9F6] border-t-2 border-[#E6E2DA]">
                            <td colspan="3" class="py-4 px-6 text-right text-xs font-bold uppercase tracking-wider text-[#57534E]">
                                Total Faktur Pembelian
                            </td>
                            <td class="py-4 px-4 text-right font-extrabold text-xl text-[#1F4E3D] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($this->totalFaktur, 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-1">
            <a href="{{ route('gudang.pembelian.index') }}" class="px-5 py-2.5 rounded-xl bg-white border border-[#E6E2DA] text-sm font-bold text-[#57534E] hover:bg-[#F4F2ED] hover:text-[#1C1917] transition-colors">
                Batal
            </a>
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="px-6 py-2.5 rounded-xl bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold shadow-sm transition-all"
            >
                <span wire:loading.remove wire:target="simpanPembelian">Simpan Pembelian & Tambah Stok</span>
                <span wire:loading wire:target="simpanPembelian">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
