<x-app-layout>
    @section('title', 'Kelola Utang, Piutang & Kas Operasional')

    <div class="space-y-6">
        <!-- BAGIAN 1: PIUTANG PELANGGAN / BON (FR-11 & FR-12) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4 border-b pb-2">1. Daftar Piutang / Bon Pelanggan (FR-12)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3 font-semibold">No. Nota & Pelanggan</th>
                            <th class="py-2.5 px-3 font-semibold">Jatuh Tempo</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Total Bon</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Sisa Tagihan</th>
                            <th class="py-2.5 px-3 font-semibold">Cicilan / Pelunasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($piutangs as $p)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-800">{{ $p->penjualan->pelanggan->nama ?? 'Pelanggan' }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $p->penjualan->no_transaksi ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $p->jatuh_tempo ? \Carbon\Carbon::parse($p->jatuh_tempo)->format('d M Y') : '-' }}</td>
                            <td class="py-3 px-3 text-right">Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}</td>
                            <td class="py-3 px-3 text-right font-bold {{ $p->sisa_tagihan > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                Rp {{ number_format($p->sisa_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @if($p->status !== 'lunas')
                                    <form action="{{ route('keuangan.pelunasan.store', $p->id_tagihan) }}" method="POST" class="flex flex-wrap gap-1.5 text-xs">
                                        @csrf
                                        <input type="hidden" name="tanggal" value="{{ now()->toDateString() }}">
                                        <input type="number" name="nominal" max="{{ $p->sisa_tagihan }}" placeholder="Nominal bayar..." required class="w-32 rounded border-slate-300 text-xs">
                                        <select name="metode" class="rounded border-slate-300 text-xs">
                                            <option value="tunai">Tunai</option>
                                            <option value="transfer">Transfer</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 text-white font-semibold rounded hover:bg-emerald-700">Bayar</button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">✓ LUNAS</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada catatan piutang pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BAGIAN 2: UTANG KE PEMASOK (FR-13) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4 border-b pb-2">2. Daftar Utang Pembelian ke Pemasok (FR-13)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3 font-semibold">No. Faktur & Pemasok</th>
                            <th class="py-2.5 px-3 font-semibold">Jatuh Tempo</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Total Utang</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Sisa Utang</th>
                            <th class="py-2.5 px-3 font-semibold">Bayar Utang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($utangs as $u)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-800">{{ $u->pembelian->pemasok->nama_pemasok ?? 'Pemasok' }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $u->pembelian->no_faktur ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $u->jatuh_tempo ? \Carbon\Carbon::parse($u->jatuh_tempo)->format('d M Y') : '-' }}</td>
                            <td class="py-3 px-3 text-right">Rp {{ number_format($u->total_tagihan, 0, ',', '.') }}</td>
                            <td class="py-3 px-3 text-right font-bold {{ $u->sisa_tagihan > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                                Rp {{ number_format($u->sisa_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @if($u->status !== 'lunas')
                                    <form action="{{ route('keuangan.pelunasan.store', $u->id_tagihan) }}" method="POST" class="flex flex-wrap gap-1.5 text-xs">
                                        @csrf
                                        <input type="hidden" name="tanggal" value="{{ now()->toDateString() }}">
                                        <input type="number" name="nominal" max="{{ $u->sisa_tagihan }}" placeholder="Nominal..." required class="w-32 rounded border-slate-300 text-xs">
                                        <select name="metode" class="rounded border-slate-300 text-xs">
                                            <option value="transfer">Transfer</option>
                                            <option value="tunai">Tunai</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1 bg-slate-800 text-white font-semibold rounded hover:bg-slate-700">Lunasi</button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">✓ LUNAS</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">Tidak ada utang ke pemasok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BAGIAN 3: KAS OPERASIONAL & PENGELUARAN LAIN (FR-14) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-800 border-b pb-2">3. Catat Pengeluaran Operasional & Pemasukan Lain (FR-14)</h2>
            <form action="{{ route('keuangan.kas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
                @csrf
                <select name="jenis_kas" required class="rounded-lg border-slate-300">
                    <option value="keluar">Pengeluaran (-)</option>
                    <option value="masuk">Pemasukan Lain (+)</option>
                </select>
                <select name="id_kategori_kas" required class="rounded-lg border-slate-300">
                    @foreach($kategoriKas as $kk)
                        <option value="{{ $kk->id_kategori_kas }}">{{ $kk->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required class="rounded-lg border-slate-300">
                <input type="text" name="keterangan" placeholder="Keterangan (Misal: Bayar Listrik)" required class="rounded-lg border-slate-300">
                <div class="flex gap-2">
                    <input type="number" name="nominal" placeholder="Nominal Rp" required class="w-full rounded-lg border-slate-300">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">Catat</button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Kategori</th>
                            <th class="py-2 px-3">Keterangan</th>
                            <th class="py-2 px-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($kasLains as $kl)
                        <tr>
                            <td class="py-2 px-3 text-xs">{{ \Carbon\Carbon::parse($kl->tanggal)->format('d M Y') }}</td>
                            <td class="py-2 px-3 text-xs">{{ $kl->kategori->nama_kategori }}</td>
                            <td class="py-2 px-3">{{ $kl->keterangan }}</td>
                            <td class="py-2 px-3 text-right font-bold {{ $kl->jenis_kas === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $kl->jenis_kas === 'masuk' ? '+' : '-' }} Rp {{ number_format($kl->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
