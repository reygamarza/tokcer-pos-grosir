<div>
    @section('title', 'POS Kasir Digital')

    @if(session('error_kasir'))
        <div class="mb-4 p-3 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 text-sm font-medium">
            ⚠️ {{ session('error_kasir') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI (2/3): Input Scan Barcode & Keranjang Belanja -->
        <div class="lg:col-span-2 space-y-4">

            <!-- Kotak Scan Barcode / Cari Nama Barang -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 relative">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Scan Barcode USB (Tekan Enter) atau Ketik Nama Barang <span class="px-1.5 py-0.5 bg-slate-200 rounded text-[10px] font-mono">F2</span>
                </label>
                <div class="flex gap-2">
                    <input
                        id="input-scan-kasir"
                        type="text"
                        wire:model.live="search"
                        wire:keydown.enter.prevent="scanAtauPilihBarcode"
                        autofocus
                        placeholder="Arahkan barcode scanner ke sini atau ketik 'Indomie'..."
                        class="w-full rounded-lg border-slate-300 text-base focus:border-emerald-500 focus:ring-emerald-500"
                    >
                    <button type="button" wire:click="scanAtauPilihBarcode" class="px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-lg hover:bg-slate-700">
                        Tambah
                    </button>
                </div>

                <!-- Dropdown Hasil Pencarian Nama Barang -->
                @if(!empty($hasilPencarian))
                    <div class="absolute left-4 right-4 mt-1 bg-white border border-slate-300 rounded-lg shadow-lg z-20 divide-y divide-slate-100">
                        @foreach($hasilPencarian as $kms)
                            <button
                                type="button"
                                wire:click="tambahKeKeranjang({{ $kms->id_kemasan }}); $set('search', '')"
                                class="w-full px-4 py-2.5 text-left hover:bg-emerald-50 flex items-center justify-between text-sm"
                            >
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $kms->barang->nama_barang }}</span>
                                    <span class="ml-1 px-2 py-0.5 text-xs rounded bg-slate-100 text-slate-600">{{ $kms->nama_kemasan }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-emerald-700">Rp {{ number_format($kms->harga_jual, 0, ',', '.') }}</span>
                                    <span class="block text-xs text-slate-400">Stok: {{ $kms->barang->stok_saat_ini }} {{ $kms->barang->satuan }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Tabel Keranjang Belanja -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                                <th class="py-3 px-4 font-semibold">Barang & Kemasan</th>
                                <th class="py-3 px-4 font-semibold text-center w-28">Qty</th>
                                <th class="py-3 px-4 font-semibold text-right">Harga Satuan</th>
                                <th class="py-3 px-4 font-semibold text-right">Subtotal</th>
                                <th class="py-3 px-4 text-center w-12"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($cart as $idKemasan => $item)
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-800">{{ $item['nama_barang'] }}</div>
                                        <div class="text-xs text-slate-500">
                                            Kemasan: {{ $item['nama_kemasan'] }}
                                            @if($item['tipe_harga'] === 'grosir')
                                                <span class="ml-1 px-2 py-0.5 font-bold rounded bg-emerald-100 text-emerald-800">HARGA GROSIR</span>
                                            @else
                                                <span class="ml-1 px-2 py-0.5 rounded bg-slate-100 text-slate-600">Eceran</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                    <div wire:key="cart-item-{{ $idKemasan }}-{{ $item['qty'] }}" class="flex items-center gap-1">
                                        <button type="button" wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] - 1 }})" class="w-6 h-6 rounded bg-slate-200 hover:bg-slate-300 font-bold text-xs">-</button>
                                        <input
                                            type="number"
                                            min="1"
                                            value="{{ $item['qty'] }}"
                                            wire:input.debounce.200ms="updateQty({{ $idKemasan }}, $event.target.value)"
                                            wire:blur="updateQty({{ $idKemasan }}, $event.target.value || 1)"
                                            class="w-14 text-center rounded border-slate-300 text-xs py-1"
                                        >
                                        <button type="button" wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] + 1 }})" class="w-6 h-6 rounded bg-emerald-100 hover:bg-emerald-200 font-bold text-emerald-800 text-xs">+</button>
                                    </div>
                                    </td>
                                    <td class="py-3 px-4 text-right font-medium">
                                        Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-slate-800">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <button type="button" wire:click="hapusItem({{ $idKemasan }})" class="text-rose-500 hover:text-rose-700 font-bold">✕</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">
                                        Keranjang belanja kosong. Scan barcode atau cari barang di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (1/3): Ringkasan Pembayaran -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between h-fit space-y-5">
            <div class="space-y-4">
                <h2 class="text-base font-bold text-slate-800 border-b pb-2">Pembayaran Kasir</h2>

                <div class="flex justify-between text-sm text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Diskon Tambahan Nota (Rp)</label>
                    <input type="number" min="0" wire:model.live="diskonTransaksi" class="w-full rounded-lg border-slate-300 text-sm text-right">
                </div>

                <div class="p-4 rounded-xl bg-slate-900 text-white">
                    <span class="text-xs text-slate-400 uppercase">Total Tagihan</span>
                    <div class="text-3xl font-extrabold text-emerald-400 mt-1">
                        Rp {{ number_format($this->totalAkhir, 0, ',', '.') }}
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Pelanggan (Opsional / Wajib jika Bon)</label>
                    <select wire:model.live="id_pelanggan" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">-- Pelanggan Umum --</option>
                        @foreach($pelanggans as $plg)
                            <option value="{{ $plg->id_pelanggan }}">
                                {{ $plg->nama }} {{ $plg->status_kredit === 'diizinkan' ? '(Bisa Bon)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Metode Pembayaran</label>
                    <select wire:model.live="metodePembayaran" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="tunai">Tunai (Cash)</option>
                        <option value="non_tunai">Non-Tunai (QRIS / Transfer)</option>
                        <option value="tempo">Kredit / Bon Pelanggan (FR-11)</option>
                    </select>
                </div>

                @if($metodePembayaran === 'tempo')
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jatuh Tempo Bon</label>
                    <input type="date" wire:model="jatuhTempoBon" value="{{ now()->addDays(14)->toDateString() }}" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                @endif

                @if($metodePembayaran === 'tunai')
                    <div class="space-y-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">
                            Uang Diterima (Rp) <span class="px-1.5 py-0.5 bg-slate-200 rounded text-[10px] font-mono">F4</span>
                        </label>
                        <input id="input-uang-bayar" type="number" min="0" wire:model.live="jumlahBayar" placeholder="0" class="w-full rounded-lg border-slate-300 text-lg font-bold text-right">

                        <!-- Tombol Pecahan Uang Cepat -->
                        <div class="grid grid-cols-4 gap-1.5 text-xs">
                            <button type="button" wire:click="setUangPas" class="py-1.5 bg-emerald-100 text-emerald-800 font-bold rounded hover:bg-emerald-200">Uang Pas</button>
                            <button type="button" wire:click="tambahNominalBayar(20000)" class="py-1.5 bg-slate-100 text-slate-700 font-semibold rounded hover:bg-slate-200">+20rb</button>
                            <button type="button" wire:click="tambahNominalBayar(50000)" class="py-1.5 bg-slate-100 text-slate-700 font-semibold rounded hover:bg-slate-200">+50rb</button>
                            <button type="button" wire:click="tambahNominalBayar(100000)" class="py-1.5 bg-slate-100 text-slate-700 font-semibold rounded hover:bg-slate-200">+100rb</button>
                        </div>
                    </div>

                    <div class="flex justify-between items-center p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                        <span class="text-sm font-medium text-emerald-800">Kembalian</span>
                        <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($this->kembalian, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <button
                type="button"
                wire:click="prosesBayar"
                class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm text-base transition"
            >
                Bayar & Cetak Struk (FR-08)
            </button>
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
