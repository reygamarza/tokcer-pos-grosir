<x-app-layout>
    @section('title', 'Riwayat Transaksi Kasir & Pembatalan (Void)')

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <div>
                <h2 class="text-base font-bold text-slate-800">Riwayat Nota Penjualan Kasir</h2>
                <p class="text-xs text-slate-500">Cetak ulang struk thermal atau lakukan pembatalan transaksi (Void) khusus Owner.</p>
            </div>
            <a href="{{ route('kasir.pos') }}" class="px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700">
                ← Kembali ke Mesin Kasir
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <th class="py-3 px-4 font-semibold">No. Nota & Waktu</th>
                        <th class="py-3 px-4 font-semibold">Kasir & Pelanggan</th>
                        <th class="py-3 px-4 font-semibold">Metode</th>
                        <th class="py-3 px-4 font-semibold text-right">Total</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($penjualans as $trx)
                    <tr class="{{ $trx->status === 'batal' ? 'bg-rose-50/40 opacity-60' : '' }}">
                        <td class="py-3 px-4">
                            <div class="font-mono font-bold text-slate-800">{{ $trx->no_transaksi }}</div>
                            <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y H:i') }}</div>
                        </td>
                        <td class="py-3 px-4 text-xs">
                            <div class="font-semibold text-slate-700">Kasir: {{ $trx->kasir->name ?? '-' }}</div>
                            <div class="text-slate-500">Pembeli: {{ $trx->pelanggan->nama ?? 'Umum' }}</div>
                        </td>
                        <td class="py-3 px-4 text-xs uppercase font-semibold text-slate-600">
                            {{ str_replace('_', ' ', $trx->metode_pembayaran) }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-slate-800">
                            Rp {{ number_format($trx->total, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($trx->status === 'selesai')
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">SELESAI</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-rose-100 text-rose-700">DIBATALKAN</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('kasir.struk', $trx->id_penjualan) }}" target="_blank" class="inline-block px-2.5 py-1 bg-slate-800 text-white text-xs font-semibold rounded hover:bg-slate-700">
                                🖨️ Struk
                            </a>

                            @if($trx->status === 'selesai')
                                @role('Owner')
                                    <form action="{{ route('kasir.riwayat.void', $trx->id_penjualan) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan nota {{ $trx->no_transaksi }}? Stok barang akan dikembalikan otomatis ke gudang.')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 border border-rose-300 text-rose-600 text-xs font-semibold rounded hover:bg-rose-50">
                                            Void
                                        </button>
                                    </form>
                                @endrole
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat transaksi kasir.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $penjualans->links() }}</div>
    </div>
</x-app-layout>
