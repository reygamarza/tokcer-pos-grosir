<div>
    @section('title', 'POS Kasir Digital')

    @if(session('error_kasir'))
        <div class="mb-5 p-4 rounded-2xl bg-[#FEF2EE] border border-[#F6CEC2] text-[#9A3412] text-sm font-medium flex items-start gap-2.5">
            <span class="shrink-0">⚠️</span>
            <span>{{ session('error_kasir') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">

        <!-- KOLOM KIRI: Input Scan Barcode & Keranjang Belanja -->
        <div class="lg:col-span-8 space-y-5 min-w-0">

            <!-- Kotak Scan Barcode / Cari Nama Barang -->
            <div class="bg-white rounded-2xl border border-[#E6E2DA] p-4 sm:p-5 shadow-[0_1px_3px_rgba(28,25,23,0.03)] relative">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <label for="input-scan-kasir" class="text-[11px] font-bold text-[#78716C] uppercase tracking-wider">
                        Scan Barcode USB (Enter) atau Cari Nama Barang
                    </label>
                    <kbd class="px-2 py-0.5 bg-[#FAF9F6] border border-[#E6E2DA] rounded-md text-[10px] font-bold text-[#57534E]">F2</kbd>
                </div>

                <div class="flex gap-2.5">
                    <div class="relative flex-1">
                        <svg class="w-5 h-5 text-[#A8A29E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
                        </svg>
                        <input
                            id="input-scan-kasir"
                            type="text"
                            wire:model.live="search"
                            wire:keydown.enter.prevent="scanAtauPilihBarcode"
                            autofocus
                            placeholder="Arahkan barcode scanner ke sini atau ketik 'Indomie'..."
                            class="w-full pl-11 pr-4 py-3 bg-[#FAF9F6] rounded-xl border border-[#E6E2DA] text-sm sm:text-base text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 transition-all"
                        >
                    </div>
                    <button
                        type="button"
                        wire:click="scanAtauPilihBarcode"
                        class="px-5 py-3 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all shrink-0"
                    >
                        Tambah
                    </button>
                </div>

                <!-- Dropdown Hasil Pencarian Nama Barang -->
                @if(!empty($hasilPencarian))
                    <div class="absolute left-4 right-4 sm:left-5 sm:right-5 mt-2 bg-white border border-[#E6E2DA] rounded-2xl shadow-[0_12px_32px_rgba(28,25,23,0.1)] z-20 overflow-hidden divide-y divide-[#F0EDE7]">
                        @foreach($hasilPencarian as $kms)
                            <button
                                type="button"
                                wire:click="tambahKeKeranjang({{ $kms->id_kemasan }}); $set('search', '')"
                                class="w-full px-4 py-3 text-left hover:bg-[#FAF9F6] flex items-center justify-between gap-4 text-sm transition-colors"
                            >
                                <div class="min-w-0">
                                    <span class="font-bold text-[#1C1917]">{{ $kms->barang->nama_barang }}</span>
                                    <span class="ml-1.5 px-2 py-0.5 text-[11px] font-semibold rounded-md bg-[#F1EFEA] text-[#57534E]">
                                        {{ $kms->nama_kemasan }}
                                    </span>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-extrabold text-[#1F4E3D] tabular-nums">
                                        Rp {{ number_format($kms->harga_jual, 0, ',', '.') }}
                                    </span>
                                    <span class="block text-[11px] text-[#78716C] tabular-nums">
                                        Stok: {{ $kms->barang->stok_saat_ini }} {{ $kms->barang->satuan }}
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Tabel Keranjang Belanja -->
            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#F0EDE7] flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-[#1C1917]">Daftar Belanja</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums">
                        {{ collect($cart)->sum('qty') }} Item
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#FAF9F6] border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-5">Barang & Kemasan</th>
                                <th class="py-3 px-4 text-center w-36">Qty</th>
                                <th class="py-3 px-4 text-right whitespace-nowrap">Harga Satuan</th>
                                <th class="py-3 px-5 text-right whitespace-nowrap">Subtotal</th>
                                <th class="py-3 px-3 text-center w-12"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($cart as $idKemasan => $item)
                                <tr class="hover:bg-[#FAF9F6]/60 transition-colors">
                                    <td class="py-3.5 px-5">
                                        <div class="font-bold text-[#1C1917] leading-snug">{{ $item['nama_barang'] }}</div>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-[#78716C]">
                                            <span>{{ $item['nama_kemasan'] }}</span>
                                            @if($item['tipe_harga'] === 'grosir')
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                                    HARGA GROSIR
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-md bg-[#F1EFEA] text-[#57534E]">
                                                    Eceran
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div wire:key="cart-item-{{ $idKemasan }}-{{ $item['qty'] }}" class="flex items-center justify-center rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] overflow-hidden w-fit mx-auto">
                                            <button
                                                type="button"
                                                wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] - 1 }})"
                                                class="w-7 h-8 flex items-center justify-center text-[#57534E] hover:bg-[#ECE8E1] font-bold text-sm transition-colors"
                                            >-</button>
                                            <input
                                                type="number"
                                                min="1"
                                                value="{{ $item['qty'] }}"
                                                wire:input.debounce.200ms="updateQty({{ $idKemasan }}, $event.target.value)"
                                                wire:blur="updateQty({{ $idKemasan }}, $event.target.value || 1)"
                                                class="w-12 h-8 text-center border-0 bg-transparent text-xs font-bold text-[#1C1917] p-0 focus:ring-0 tabular-nums"
                                            >
                                            <button
                                                type="button"
                                                wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] + 1 }})"
                                                class="w-7 h-8 flex items-center justify-center text-[#1F4E3D] hover:bg-[#EAF2EE] font-bold text-sm transition-colors"
                                            >+</button>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-medium text-[#57534E] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right font-extrabold text-[#1C1917] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center">
                                        <button
                                            type="button"
                                            wire:click="hapusItem({{ $idKemasan }})"
                                            class="w-7 h-7 rounded-lg text-[#A8A29E] hover:bg-[#FEF2EE] hover:text-[#9A3412] font-bold text-xs transition-colors inline-flex items-center justify-center"
                                            title="Hapus item"
                                        >
                                            ✕
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 px-4 text-center">
                                        <span class="text-3xl block mb-2">🧾</span>
                                        <p class="text-sm font-bold text-[#1C1917]">Keranjang belanja masih kosong</p>
                                        <p class="text-xs text-[#78716C] mt-1">Scan barcode atau cari nama barang di kolom atas (tekan <strong>F2</strong>).</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Ringkasan Pembayaran (Sticky) -->
        <div class="lg:col-span-4 sticky top-24">
            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_4px_20px_rgba(28,25,23,0.04)] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#F0EDE7]">
                    <h2 class="text-base font-extrabold text-[#1C1917]">Pembayaran Kasir</h2>
                </div>

                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center text-sm text-[#57534E]">
                        <span>Subtotal</span>
                        <span class="font-bold text-[#1C1917] tabular-nums">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Diskon Tambahan Nota (Rp)</label>
                        <input
                            type="number"
                            min="0"
                            wire:model.live="diskonTransaksi"
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-sm font-semibold text-[#1C1917] text-right px-3.5 py-2.5 focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                    </div>

                    <!-- Hero Total Tagihan -->
                    <div class="p-4 rounded-2xl bg-[#1F4E3D] text-white shadow-sm">
                        <span class="text-[11px] font-semibold text-white/75 uppercase tracking-wider">Total Tagihan</span>
                        <div class="text-3xl font-extrabold mt-1 tabular-nums tracking-tight">
                            Rp {{ number_format($this->totalAkhir, 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Pelanggan (Wajib jika Bon)</label>
                        <select
                            wire:model.live="id_pelanggan"
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-sm font-medium text-[#1C1917] px-3.5 py-2.5 focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                            <option value="">-- Pelanggan Umum --</option>
                            @foreach($pelanggans as $plg)
                                <option value="{{ $plg->id_pelanggan }}">
                                    {{ $plg->nama }} {{ $plg->status_kredit === 'diizinkan' ? '(Bisa Bon)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Metode Pembayaran</label>
                        <select
                            wire:model.live="metodePembayaran"
                            class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-sm font-medium text-[#1C1917] px-3.5 py-2.5 focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                        >
                            <option value="tunai">Tunai (Cash)</option>
                            <option value="non_tunai">Non-Tunai (QRIS / Transfer)</option>
                            <option value="tempo">Kredit / Bon Pelanggan</option>
                        </select>
                    </div>

                    @if($metodePembayaran === 'tempo')
                        <div>
                            <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Jatuh Tempo Bon</label>
                            <input
                                type="date"
                                wire:model="jatuhTempoBon"
                                value="{{ now()->addDays(14)->toDateString() }}"
                                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-sm font-medium text-[#1C1917] px-3.5 py-2.5 focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >
                        </div>
                    @endif

                    @if($metodePembayaran === 'tunai')
                        <div class="space-y-2.5 pt-1">
                            <div class="flex items-center justify-between">
                                <label for="input-uang-bayar" class="text-xs font-semibold text-[#57534E]">Uang Diterima (Rp)</label>
                                <kbd class="px-2 py-0.5 bg-[#FAF9F6] border border-[#E6E2DA] rounded-md text-[10px] font-bold text-[#57534E]">F4</kbd>
                            </div>
                            <input
                                id="input-uang-bayar"
                                type="number"
                                min="0"
                                wire:model.live="jumlahBayar"
                                placeholder="0"
                                class="w-full rounded-xl border border-[#E6E2DA] bg-white text-xl font-extrabold text-[#1C1917] text-right px-3.5 py-2.5 focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                            >

                            <!-- Tombol Pecahan Uang Cepat -->
                            <div class="grid grid-cols-4 gap-1.5 text-xs">
                                <button type="button" wire:click="setUangPas" class="py-2 bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6] font-bold rounded-lg hover:bg-[#DCE9E2] transition-colors">
                                    Pas
                                </button>
                                <button type="button" wire:click="tambahNominalBayar(20000)" class="py-2 bg-[#FAF9F6] text-[#44403C] border border-[#E6E2DA] font-semibold rounded-lg hover:bg-[#ECE8E1] transition-colors tabular-nums">
                                    +20rb
                                </button>
                                <button type="button" wire:click="tambahNominalBayar(50000)" class="py-2 bg-[#FAF9F6] text-[#44403C] border border-[#E6E2DA] font-semibold rounded-lg hover:bg-[#ECE8E1] transition-colors tabular-nums">
                                    +50rb
                                </button>
                                <button type="button" wire:click="tambahNominalBayar(100000)" class="py-2 bg-[#FAF9F6] text-[#44403C] border border-[#E6E2DA] font-semibold rounded-lg hover:bg-[#ECE8E1] transition-colors tabular-nums">
                                    +100rb
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-between items-center p-3.5 rounded-xl bg-[#EAF2EE] border border-[#CBE0D6]">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#1F4E3D]">Kembalian</span>
                            <span class="text-lg font-extrabold text-[#1F4E3D] tabular-nums">
                                Rp {{ number_format($this->kembalian, 0, ',', '.') }}
                            </span>
                        </div>
                    @endif

                    <button
                        type="button"
                        wire:click="prosesBayar"
                        wire:loading.attr="disabled"
                        class="w-full py-3.5 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white font-bold rounded-xl shadow-sm text-sm transition-all flex items-center justify-center gap-2 mt-2"
                    >
                        <span wire:loading.remove wire:target="prosesBayar">Bayar & Cetak Struk →</span>
                        <span wire:loading wire:target="prosesBayar">Memproses transaksi...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('keydown', function (e) {
            if (e.key === 'F2') {
                e.preventDefault();
                const scanInput = document.getElementById('input-scan-kasir');
                if (scanInput) { scanInput.focus(); scanInput.select(); }
            }
            if (e.key === 'F4') {
                e.preventDefault();
                const bayarInput = document.getElementById('input-uang-bayar');
                if (bayarInput) { bayarInput.focus(); bayarInput.select(); }
            }
        });
    </script>
</div>
