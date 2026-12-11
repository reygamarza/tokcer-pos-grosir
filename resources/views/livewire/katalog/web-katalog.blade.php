<div>
    @if(session('error_katalog'))
        <div class="mb-4 p-4 rounded-xl bg-rose-100 border border-rose-300 text-rose-800 text-sm font-medium">
            ⚠️ {{ session('error_katalog') }}
        </div>
    @endif

    <!-- Filter & Tombol Keranjang -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari sembako, mie instan, minuman..." class="w-full sm:w-80 rounded-xl border-slate-300 text-sm">
            <select wire:model.live="kategoriFilter" class="rounded-xl border-slate-300 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <button type="button" wire:click="$toggle('showCart')" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 flex items-center justify-center gap-2">
            🛒 Keranjang Belanja ({{ collect($cart)->sum('qty') }} item)
        </button>
    </div>

    <!-- Drawer / Panel Keranjang Belanja -->
    @if($showCart)
        <div class="mb-8 bg-white rounded-2xl shadow-md border border-emerald-200 p-6 space-y-4">
            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="text-base font-bold text-slate-800">Keranjang Pesanan Online (FR-18)</h2>
                <button type="button" wire:click="$set('showCart', false)" class="text-slate-400 hover:text-slate-700 font-bold">✕ Tutup</button>
            </div>

            @forelse($cart as $idKemasan => $item)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 py-2 border-b border-slate-100 text-sm">
                    <div>
                        <span class="font-bold text-slate-800">{{ $item['nama_barang'] }}</span>
                        <span class="text-xs text-slate-500">({{ $item['nama_kemasan'] }})</span>
                        @if($item['tipe_harga'] === 'grosir')
                            <span class="ml-1 px-2 py-0.5 text-[10px] font-bold rounded bg-emerald-100 text-emerald-800">GROSIR</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] - 1 }})" class="w-7 h-7 rounded bg-slate-200 hover:bg-slate-300 font-bold text-slate-700">-</button>
                        <input
                            type="number"
                            min="1"
                            value="{{ $item['qty'] }}"
                            wire:input.debounce.250ms="updateQty({{ $idKemasan }}, $event.target.value)"
                            wire:blur="updateQty({{ $idKemasan }}, $event.target.value || 1)"
                            class="w-16 text-center rounded border-slate-300 text-xs py-1"
                        >
                        <button type="button" wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] + 1 }})" class="w-7 h-7 rounded bg-emerald-100 hover:bg-emerald-200 font-bold text-emerald-800">+</button>
                        <span class="font-bold text-emerald-700 w-28 text-right ml-2">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400 py-4 text-center">Keranjang masih kosong.</p>
            @endforelse

            @if(!empty($cart))
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <input type="text" wire:model="catatan" placeholder="Catatan pesanan (misal: Diambil jam 4 sore)..." class="flex-1 rounded-lg border-slate-300 text-sm">
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <span class="text-xs text-slate-500 block">Total Tagihan</span>
                            <span class="text-lg font-extrabold text-emerald-700">Rp {{ number_format($this->totalBelanja, 0, ',', '.') }}</span>
                        </div>
                        <button type="button" wire:click="checkout" class="px-6 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 text-sm">
                            Buat Pesanan & Bayar →
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Grid Katalog Produk (FR-17) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($barangs as $barang)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-2">
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                            {{ $barang->kategori->nama_kategori }}
                        </span>
                        <span class="text-xs font-medium {{ $barang->stok_saat_ini > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $barang->stok_saat_ini > 0 ? "Stok: {$barang->stok_saat_ini} {$barang->satuan}" : 'Stok Habis' }}
                        </span>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-800">{{ $barang->nama_barang }}</h3>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 space-y-2">
                    @foreach($barang->kemasan as $kms)
                        <div class="flex items-center justify-between bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                            <div>
                                <div class="text-xs font-semibold text-slate-700">{{ $kms->nama_kemasan }}</div>
                                <div class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($kms->harga_jual, 0, ',', '.') }}</div>
                                @if($kms->aturanGrosir->isNotEmpty())
                                    @php $grs = $kms->aturanGrosir->first(); @endphp
                                    <div class="text-[11px] text-blue-600">Beli ≥ {{ $grs->qty_minimum }}: Rp {{ number_format($grs->harga_grosir, 0, ',', '.') }}</div>
                                @endif
                            </div>
                            <button
                                type="button"
                                wire:click="tambahKeranjang({{ $kms->id_kemasan }})"
                                {{ $barang->stok_saat_ini < $kms->isi_per_kemasan ? 'disabled' : '' }}
                                class="px-3 py-1.5 bg-emerald-600 disabled:bg-slate-300 text-white text-xs font-bold rounded-lg hover:bg-emerald-700"
                            >
                                + Pesan
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-400">Produk tidak ditemukan.</div>
        @endforelse
    </div>

    <!-- Floating Bottom Cart Bar (Khusus Layar Mobile / HP) -->
    @if(!empty($cart))
        <div class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-slate-900 text-white px-4 py-3 shadow-2xl border-t border-slate-700 flex items-center justify-between">
            <div>
                <span class="text-[11px] text-slate-300 block">{{ collect($cart)->sum('qty') }} item di keranjang</span>
                <span class="text-base font-extrabold text-emerald-400">Rp {{ number_format($this->totalBelanja, 0, ',', '.') }}</span>
            </div>
            <button type="button" wire:click="$set('showCart', true)" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl">
                Lihat & Checkout →
            </button>
        </div>
    @endif
</div>
