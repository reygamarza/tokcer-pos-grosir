<x-app-layout>
    @section('title', 'Antrean Pesanan Online Pelanggan')

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="mb-4 border-b pb-3">
            <h2 class="text-base font-bold text-slate-800">Daftar Pesanan Masuk dari Katalog Online (FR-18)</h2>
            <p class="text-xs text-slate-500">Siapkan barang pesanan yang sudah lunas dibayar via Midtrans lalu tandai siap diambil.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <th class="py-3 px-4 font-semibold">No. Pesanan & Pemesan</th>
                        <th class="py-3 px-4 font-semibold">Daftar Item</th>
                        <th class="py-3 px-4 font-semibold text-right">Total & Pembayaran</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-right">Tindakan Toko</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($pesanans as $p)
                    <tr>
                        <td class="py-3 px-4">
                            <div class="font-mono font-bold text-slate-800">{{ $p->no_pesanan }}</div>
                            <div class="text-xs font-semibold text-slate-700">{{ $p->pelanggan->nama ?? 'Pelanggan' }}</div>
                            <div class="text-[11px] text-slate-400">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y H:i') }}</div>
                            @if($p->catatan)
                                <div class="mt-1 text-[11px] italic text-amber-700 bg-amber-50 px-2 py-0.5 rounded">Catatan: "{{ $p->catatan }}"</div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-xs space-y-1">
                            @foreach($p->detail as $det)
                                <div>• <strong>{{ $det->qty }}x</strong> {{ $det->kemasan->barang->nama_barang }} ({{ $det->kemasan->nama_kemasan }})</div>
                            @endforeach
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="font-bold text-slate-800">Rp {{ number_format($p->total, 0, ',', '.') }}</div>
                            <span class="text-[11px] px-2 py-0.5 rounded {{ ($p->pembayaran->status_pembayaran ?? '') === 'berhasil' ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'bg-slate-100 text-slate-500' }}">
                                {{ strtoupper($p->pembayaran->status_pembayaran ?? 'PENDING') }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @php
                                $badge = match($p->status_pesanan) {
                                    'menunggu_pembayaran' => 'bg-amber-100 text-amber-800',
                                    'diproses'            => 'bg-blue-100 text-blue-800',
                                    'siap_diambil'        => 'bg-purple-100 text-purple-800',
                                    'selesai'             => 'bg-emerald-100 text-emerald-700',
                                    default               => 'bg-rose-100 text-rose-700',
                                };
                            @endphp
                            <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $badge }}">
                                {{ strtoupper(str_replace('_', ' ', $p->status_pesanan)) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if($p->status_pesanan === 'diproses')
                                <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="siap_diambil">
                                    <button type="submit" class="px-3 py-1.5 bg-purple-600 text-white text-xs font-semibold rounded-lg hover:bg-purple-700">
                                        ✓ Tandai Siap Diambil
                                    </button>
                                </form>
                            @elseif($p->status_pesanan === 'siap_diambil')
                                <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="selesai">
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700">
                                        ✓ Pesanan Diambil (Selesai)
                                    </button>
                                </form>
                            @elseif($p->status_pesanan === 'menunggu_pembayaran')
                                <form action="{{ route('kasir.pesanan-online.status', $p->id_pesanan) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="batal">
                                    <button type="submit" class="px-2.5 py-1 border border-rose-200 text-rose-600 text-xs rounded hover:bg-rose-50">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Tuntas</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada pesanan online masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pesanans->links() }}</div>
    </div>
</x-app-layout>
