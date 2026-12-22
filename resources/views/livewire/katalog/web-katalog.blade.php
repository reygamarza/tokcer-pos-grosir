<div>
    @if(session('error_katalog'))
        <div class="mb-5 p-4 rounded-2xl bg-[#FEF2EE] border border-[#F6CEC2] text-[#9A3412] text-sm font-medium flex items-start gap-2.5">
            <span class="shrink-0">⚠️</span>
            <span>{{ session('error_katalog') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 xl:gap-8 items-start">
        <!-- Kolom Kiri: Pencarian, Kategori & Katalog Produk -->
        <div class="lg:col-span-8 space-y-5 min-w-0">
            <!-- Header & Search Bar -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <svg class="w-5 h-5 text-[#A8A29E] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
                        </svg>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari sembako, mie instan, beras, minyak, minuman..."
                            class="w-full pl-11 pr-4 py-3 bg-white rounded-2xl border border-[#E6E2DA] text-sm text-[#1C1917] placeholder:text-[#A8A29E] shadow-[0_1px_2px_rgba(28,25,23,0.03)] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 transition-all"
                        >
                    </div>

                    <!-- Select kategori khusus fallback cepat di HP kecil -->
                    <select
                        wire:model.live="kategoriFilter"
                        class="sm:hidden w-full py-3 px-4 bg-white rounded-2xl border border-[#E6E2DA] text-sm font-medium text-[#44403C] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Chip Kategori (Ramah Warga & Mudah Diklik) -->
                <div class="hidden sm:flex items-center gap-2 overflow-x-auto pb-1">
                    <button
                        type="button"
                        wire:click="$set('kategoriFilter', '')"
                        class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap border transition-all duration-200 {{ $kategoriFilter === '' ? 'bg-[#1F4E3D] text-white border-[#1F4E3D] shadow-sm' : 'bg-white text-[#44403C] border-[#E6E2DA] hover:border-[#1F4E3D]/40 hover:text-[#1F4E3D]' }}"
                    >
                        Semua Produk
                    </button>
                    @foreach($kategoris as $kat)
                        <button
                            type="button"
                            wire:click="$set('kategoriFilter', '{{ $kat->id_kategori }}')"
                            class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap border transition-all duration-200 {{ (string) $kategoriFilter === (string) $kat->id_kategori ? 'bg-[#1F4E3D] text-white border-[#1F4E3D] shadow-sm' : 'bg-white text-[#44403C] border-[#E6E2DA] hover:border-[#1F4E3D]/40 hover:text-[#1F4E3D]' }}"
                        >
                            {{ $kat->nama_kategori }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Grid Katalog Produk -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
                @forelse($barangs as $barang)
                    <div class="bg-white rounded-2xl border border-[#E6E2DA] p-4 flex flex-col justify-between shadow-[0_1px_3px_rgba(28,25,23,0.03)] hover:shadow-[0_8px_24px_rgba(28,25,23,0.06)] hover:border-[#D6D1C7] transition-all duration-200">
                        <div>
                            <!-- Foto / Placeholder Produk -->
                            <div class="relative mb-3.5 h-36 w-full rounded-xl bg-[#F4F2ED] overflow-hidden flex items-center justify-center border border-[#ECE8E1]">
                                @if($barang->gambar)
                                    <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="h-full w-full object-cover">
                                @else
                                    <div class="text-center text-[#A8A29E]">
                                        <span class="text-3xl block mb-0.5">📦</span>
                                        <span class="text-[11px] font-medium tracking-wide">{{ $barang->kode_sku }}</span>
                                    </div>
                                @endif

                                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-white/95 text-[#57534E] border border-[#E6E2DA] shadow-sm">
                                    {{ $barang->kategori->nama_kategori }}
                                </span>
                            </div>

                            <!-- Nama & Info Stok -->
                            <h3 class="text-[15px] font-bold text-[#1C1917] leading-snug line-clamp-2">
                                {{ $barang->nama_barang }}
                            </h3>
                            <p class="mt-1 text-xs font-medium {{ $barang->stok_saat_ini > 0 ? 'text-[#2F7A5B]' : 'text-[#B91C1C]' }}">
                                {{ $barang->stok_saat_ini > 0 ? "Tersedia: {$barang->stok_saat_ini} {$barang->satuan}" : 'Stok sedang habis' }}
                            </p>
                        </div>

                        <!-- Pilihan Kemasan & Harga -->
                        <div class="mt-4 pt-3.5 border-t border-[#F0EDE7] space-y-2.5">
                            @foreach($barang->kemasan as $kms)
                                <div class="bg-[#FAF9F6] p-3 rounded-xl border border-[#ECE8E1] space-y-2.5">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <span class="text-xs font-semibold text-[#57534E]">{{ $kms->nama_kemasan }}</span>
                                        </div>
                                        <div class="mt-0.5 text-lg font-extrabold text-[#1C1917] tabular-nums tracking-tight">
                                            Rp {{ number_format($kms->harga_jual, 0, ',', '.') }}
                                        </div>
                                        @if($kms->aturanGrosir->isNotEmpty())
                                            @php $grs = $kms->aturanGrosir->first(); @endphp
                                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-md bg-[#EAF2EE] text-[#1F4E3D] text-[11px] font-semibold tabular-nums">
                                                Grosir Rp {{ number_format($grs->harga_grosir, 0, ',', '.') }} (min {{ $grs->qty_minimum }})
                                            </div>
                                        @endif
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="tambahKeranjang({{ $kms->id_kemasan }})"
                                        {{ $barang->stok_saat_ini < $kms->isi_per_kemasan ? 'disabled' : '' }}
                                        class="w-full py-2.5 px-3 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] disabled:bg-[#D6D3CD] disabled:text-[#78716C] text-white text-xs font-bold rounded-xl transition-all duration-150"
                                    >
                                        {{ $barang->stok_saat_ini < $kms->isi_per_kemasan ? 'Habis' : '+ Tambah' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-[#E6E2DA] py-16 px-4 text-center">
                        <span class="text-4xl block mb-2">🔍</span>
                        <p class="text-base font-bold text-[#1C1917]">Produk tidak ditemukan</p>
                        <p class="text-sm text-[#78716C] mt-1">Coba kata kunci lain atau pilih kategori "Semua Produk".</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan (Desktop): Sticky Keranjang Belanja -->
        <aside class="hidden lg:block lg:col-span-4 sticky top-24">
            <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_4px_20px_rgba(28,25,23,0.04)] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#F0EDE7] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#1F4E3D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7.5h13M9 21a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                        </svg>
                        <h2 class="text-base font-extrabold text-[#1C1917]">Keranjang Belanja</h2>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums">
                        {{ collect($cart)->sum('qty') }} Item
                    </span>
                </div>

                <div class="p-5 space-y-4">
                    <div class="max-h-[340px] overflow-y-auto pr-1 divide-y divide-[#F0EDE7]">
                        @forelse($cart as $idKemasan => $item)
                            <div class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#1C1917] leading-snug">{{ $item['nama_barang'] }}</p>
                                    <p class="text-xs text-[#78716C] mt-0.5">{{ $item['nama_kemasan'] }}</p>
                                    <p class="text-xs font-bold text-[#1F4E3D] mt-1 tabular-nums">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </p>
                                    @if($item['tipe_harga'] === 'grosir')
                                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-md bg-[#EAF2EE] text-[#1F4E3D] text-[10px] font-bold">
                                            Hemat • Harga Grosir
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] shrink-0 overflow-hidden">
                                    <button
                                        type="button"
                                        wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] - 1 }})"
                                        class="w-7 h-8 flex items-center justify-center text-[#57534E] hover:bg-[#ECE8E1] font-bold text-sm transition-colors"
                                    >-</button>
                                    <input
                                        type="number"
                                        inputmode="numeric"
                                        min="1"
                                        wire:key="cart-desktop-qty-{{ $idKemasan }}-{{ $item['qty'] }}"
                                        value="{{ $item['qty'] }}"
                                        wire:input.debounce.400ms="updateQty({{ $idKemasan }}, $event.target.value)"
                                        class="w-10 h-8 text-center border-0 bg-transparent text-xs font-bold text-[#1C1917] p-0 focus:ring-0 tabular-nums"
                                    >
                                    <button
                                        type="button"
                                        wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] + 1 }})"
                                        class="w-7 h-8 flex items-center justify-center text-[#1F4E3D] hover:bg-[#EAF2EE] font-bold text-sm transition-colors"
                                    >+</button>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <span class="text-3xl block mb-2">🛒</span>
                                <p class="text-sm font-semibold text-[#57534E]">Keranjang masih kosong</p>
                                <p class="text-xs text-[#A8A29E] mt-1">Pilih barang di samping lalu klik <strong>+ Tambah</strong>.</p>
                            </div>
                        @endforelse
                    </div>

                    @if(!empty($cart))
                        <div class="pt-3 border-t border-[#F0EDE7] space-y-4">
                            <input
                                type="text"
                                wire:model="catatan"
                                placeholder="Catatan pesanan (misal: diambil jam 4 sore)..."
                                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] text-xs px-3.5 py-2.5 text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                            >

                            <div class="flex items-center justify-between pt-1">
                                <span class="text-sm font-semibold text-[#57534E]">Total Tagihan</span>
                                <span class="text-xl font-extrabold text-[#1C1917] tabular-nums">
                                    Rp {{ number_format($this->totalBelanja, 0, ',', '.') }}
                                </span>
                            </div>

                            <button
                                type="button"
                                wire:click="checkout"
                                wire:loading.attr="disabled"
                                class="w-full py-3.5 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all flex items-center justify-center gap-2"
                            >
                                <span wire:loading.remove wire:target="checkout">Pesan Sekarang →</span>
                                <span wire:loading wire:target="checkout">Memproses pesanan...</span>
                            </button>

                            <p class="text-[11px] text-center text-[#78716C] flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.1 0 2 .9 2 2v3h-4v-3c0-1.1.9-2 2-2zm6-2V7a6 6 0 1 0-12 0v2H4v11h16V9h-2z"/>
                                </svg>
                                Bayar aman via Midtrans (QRIS / VA / E-Wallet)
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <!-- Floating Bottom Cart Bar (Khusus HP / Tablet) -->
    @if(!empty($cart))
        <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 border-t border-[#E6E2DA] shadow-[0_-8px_24px_rgba(28,25,23,0.08)] flex items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-semibold text-[#78716C] block tabular-nums">{{ collect($cart)->sum('qty') }} item di keranjang</span>
                <span class="text-base font-extrabold text-[#1C1917] tabular-nums">Rp {{ number_format($this->totalBelanja, 0, ',', '.') }}</span>
            </div>
            <button
                type="button"
                wire:click="$set('showCart', true)"
                class="px-5 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] text-white text-sm font-bold rounded-xl shadow-sm transition-colors"
            >
                Lihat & Bayar →
            </button>
        </div>
    @endif

    <!-- Drawer Keranjang Belanja (Khusus HP / Tablet) -->
    @if($showCart)
        <div class="lg:hidden fixed inset-0 z-50 flex flex-col justify-end bg-black/40 backdrop-blur-[2px]">
            <div class="bg-white rounded-t-3xl max-h-[85vh] flex flex-col shadow-2xl">
                <div class="px-5 py-4 border-b border-[#F0EDE7] flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-[#1C1917]">Keranjang Belanja ({{ collect($cart)->sum('qty') }})</h2>
                    <button type="button" wire:click="$set('showCart', false)" class="w-8 h-8 rounded-full bg-[#F4F2ED] text-[#57534E] font-bold flex items-center justify-center">✕</button>
                </div>

                <div class="p-5 overflow-y-auto divide-y divide-[#F0EDE7] flex-1">
                    @forelse($cart as $idKemasan => $item)
                        <div class="py-3 first:pt-0 flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-[#1C1917]">{{ $item['nama_barang'] }}</p>
                                <p class="text-xs text-[#78716C]">{{ $item['nama_kemasan'] }}</p>
                                <p class="text-xs font-bold text-[#1F4E3D] mt-1 tabular-nums">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                @if($item['tipe_harga'] === 'grosir')
                                    <span class="inline-flex mt-1 px-2 py-0.5 rounded bg-[#EAF2EE] text-[#1F4E3D] text-[10px] font-bold">Harga Grosir</span>
                                @endif
                            </div>
                            <div class="flex items-center rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] shrink-0 overflow-hidden">
                                <button
                                    type="button"
                                    wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] - 1 }})"
                                    wire:loading.attr="disabled"
                                    class="w-8 h-8 flex items-center justify-center font-bold text-[#57534E] disabled:opacity-50"
                                >-</button>
                                <input
                                    type="number"
                                    inputmode="numeric"
                                    min="1"
                                    wire:key="cart-mobile-qty-{{ $idKemasan }}-{{ $item['qty'] }}"
                                    value="{{ $item['qty'] }}"
                                    wire:input.debounce.400ms="updateQty({{ $idKemasan }}, $event.target.value)"
                                    class="w-10 h-8 text-center border-0 bg-transparent text-xs font-bold text-[#1C1917] p-0 focus:ring-0 tabular-nums"
                                >
                                <button
                                    type="button"
                                    wire:click="updateQty({{ $idKemasan }}, {{ $item['qty'] + 1 }})"
                                    wire:loading.attr="disabled"
                                    class="w-8 h-8 flex items-center justify-center font-bold text-[#1F4E3D] disabled:opacity-50"
                                >+</button>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-[#78716C]">Keranjang masih kosong.</p>
                    @endforelse
                </div>

                @if(!empty($cart))
                    <div class="p-5 border-t border-[#F0EDE7] bg-[#FAF9F6] space-y-3">
                        <input type="text" wire:model="catatan" placeholder="Catatan pesanan..." class="w-full rounded-xl border border-[#E6E2DA] bg-white text-sm px-3.5 py-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-[#57534E]">Total Tagihan</span>
                            <span class="text-lg font-extrabold text-[#1C1917] tabular-nums">Rp {{ number_format($this->totalBelanja, 0, ',', '.') }}</span>
                        </div>
                        <button type="button" wire:click="checkout" class="w-full py-3.5 bg-[#1F4E3D] text-white text-sm font-bold rounded-xl">
                            Pesan Sekarang →
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
