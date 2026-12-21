<x-app-layout>
    @section('title', 'Kelola Utang, Piutang & Kas Operasional')

    <div class="space-y-6">
        <!-- BAGIAN 1: PIUTANG PELANGGAN / BON -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">1. Daftar Piutang / Bon Pelanggan</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Pantau tagihan bon pelanggan dan catat pembayaran cicilan maupun pelunasan.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $piutangs->count() }} Tagihan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6 whitespace-nowrap">No. Nota & Pelanggan</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Jatuh Tempo</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Total Bon</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Sisa Tagihan</th>
                            <th class="py-3.5 px-6">Cicilan / Pelunasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($piutangs as $p)
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-[#1C1917]">{{ $p->penjualan->pelanggan->nama ?? 'Pelanggan' }}</div>
                                    <div class="text-xs font-mono text-[#78716C] mt-0.5">{{ $p->penjualan->no_transaksi ?? '-' }}</div>
                                </td>

                                <td class="py-4 px-4 text-xs text-[#57534E] whitespace-nowrap tabular-nums">
                                    {{ $p->jatuh_tempo ? \Carbon\Carbon::parse($p->jatuh_tempo)->format('d M Y') : '-' }}
                                </td>

                                <td class="py-4 px-4 text-right text-[#44403C] font-semibold tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-4 text-right font-extrabold tabular-nums whitespace-nowrap {{ $p->sisa_tagihan > 0 ? 'text-[#9A3412]' : 'text-[#1F4E3D]' }}">
                                    Rp {{ number_format($p->sisa_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-6">
                                    @if($p->status !== 'lunas')
                                        <form action="{{ route('keuangan.pelunasan.store', $p->id_tagihan) }}" method="POST" class="flex flex-wrap items-center gap-2 text-xs">
                                            @csrf
                                            <input type="hidden" name="tanggal" value="{{ now()->toDateString() }}">
                                            <input
                                                type="number"
                                                name="nominal"
                                                max="{{ $p->sisa_tagihan }}"
                                                placeholder="Nominal bayar..."
                                                required
                                                class="w-32 rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3 py-1.5 text-xs font-semibold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                                            >
                                            <select
                                                name="metode"
                                                class="rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] py-1.5 pl-3 pr-7 text-xs font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                                            >
                                                <option value="tunai">Tunai</option>
                                                <option value="transfer">Transfer</option>
                                            </select>
                                            <button type="submit" class="px-3.5 py-1.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white font-bold rounded-xl shadow-sm transition-all">
                                                Bayar
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                            ✓ LUNAS
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center text-xs text-[#A8A29E]">
                                    Belum ada catatan piutang pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BAGIAN 2: UTANG KE PEMASOK -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">2. Daftar Utang Pembelian ke Pemasok</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Kelola faktur tempo ke distributor agar pembayaran tepat waktu.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $utangs->count() }} Faktur
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6 whitespace-nowrap">No. Faktur & Pemasok</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Jatuh Tempo</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Total Utang</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Sisa Utang</th>
                            <th class="py-3.5 px-6">Bayar Utang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($utangs as $u)
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-[#1C1917]">{{ $u->pembelian->pemasok->nama_pemasok ?? 'Pemasok' }}</div>
                                    <div class="text-xs font-mono text-[#78716C] mt-0.5">{{ $u->pembelian->no_faktur ?? '-' }}</div>
                                </td>

                                <td class="py-4 px-4 text-xs text-[#57534E] whitespace-nowrap tabular-nums">
                                    {{ $u->jatuh_tempo ? \Carbon\Carbon::parse($u->jatuh_tempo)->format('d M Y') : '-' }}
                                </td>

                                <td class="py-4 px-4 text-right text-[#44403C] font-semibold tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($u->total_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-4 text-right font-extrabold tabular-nums whitespace-nowrap {{ $u->sisa_tagihan > 0 ? 'text-[#9A5B13]' : 'text-[#1F4E3D]' }}">
                                    Rp {{ number_format($u->sisa_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-6">
                                    @if($u->status !== 'lunas')
                                        <form action="{{ route('keuangan.pelunasan.store', $u->id_tagihan) }}" method="POST" class="flex flex-wrap items-center gap-2 text-xs">
                                            @csrf
                                            <input type="hidden" name="tanggal" value="{{ now()->toDateString() }}">
                                            <input
                                                type="number"
                                                name="nominal"
                                                max="{{ $u->sisa_tagihan }}"
                                                placeholder="Nominal..."
                                                required
                                                class="w-32 rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3 py-1.5 text-xs font-semibold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                                            >
                                            <select
                                                name="metode"
                                                class="rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] py-1.5 pl-3 pr-7 text-xs font-semibold text-[#1C1917] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                                            >
                                                <option value="transfer">Transfer</option>
                                                <option value="tunai">Tunai</option>
                                            </select>
                                            <button type="submit" class="px-3.5 py-1.5 bg-[#1C1917] hover:bg-[#292524] active:scale-[0.99] text-white font-bold rounded-xl shadow-sm transition-all">
                                                Lunasi
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                            ✓ LUNAS
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center text-xs text-[#A8A29E]">
                                    Tidak ada utang ke pemasok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BAGIAN 3: KAS OPERASIONAL & PENGELUARAN LAIN -->
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">3. Catat Pengeluaran Operasional & Pemasukan Lain</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Rekam biaya listrik, sewa, gaji, atau pemasukan di luar transaksi kasir.</p>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <form action="{{ route('keuangan.kas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-sm bg-[#FAF9F6] p-4 rounded-2xl border border-[#ECE8E1]">
                    @csrf
                    <select
                        name="jenis_kas"
                        required
                        class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        <option value="keluar">Pengeluaran (-)</option>
                        <option value="masuk">Pemasukan Lain (+)</option>
                    </select>

                    <select
                        name="id_kategori_kas"
                        required
                        class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-medium text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                        @foreach($kategoriKas as $kk)
                            <option value="{{ $kk->id_kategori_kas }}">{{ $kk->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ now()->toDateString() }}"
                        required
                        class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                    >

                    <input
                        type="text"
                        name="keterangan"
                        placeholder="Keterangan (Misal: Bayar Listrik)"
                        required
                        class="rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs text-[#1C1917] placeholder:text-[#A8A29E] focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >

                    <div class="flex gap-2">
                        <input
                            type="number"
                            name="nominal"
                            placeholder="Nominal Rp"
                            required
                            class="w-full rounded-xl border border-[#E6E2DA] bg-white px-3.5 py-2.5 text-xs font-bold text-[#1C1917] placeholder:text-[#A8A29E] placeholder:font-normal focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                        >
                        <button
                            type="submit"
                            class="px-4 py-2.5 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition-all shrink-0"
                        >
                            Catat
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto -mx-5 sm:-mx-6">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#FAF9F6]/60 border-y border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                                <th class="py-3 px-6 whitespace-nowrap">Tanggal</th>
                                <th class="py-3 px-4 whitespace-nowrap">Kategori</th>
                                <th class="py-3 px-4">Keterangan</th>
                                <th class="py-3 px-6 text-right whitespace-nowrap">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE7]">
                            @forelse($kasLains as $kl)
                                <tr class="hover:bg-[#FAF9F6]/70 transition-colors">
                                    <td class="py-3.5 px-6 text-xs text-[#78716C] whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($kl->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F1EFEA] text-[#57534E] text-[11px] font-semibold">
                                            {{ $kl->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#1C1917] font-medium">
                                        {{ $kl->keterangan }}
                                    </td>
                                    <td class="py-3.5 px-6 text-right font-extrabold tabular-nums whitespace-nowrap {{ $kl->jenis_kas === 'masuk' ? 'text-[#1F4E3D]' : 'text-[#9A3412]' }}">
                                        {{ $kl->jenis_kas === 'masuk' ? '+' : '-' }} Rp {{ number_format($kl->nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 px-4 text-center text-xs text-[#A8A29E]">
                                        Belum ada catatan kas operasional.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
