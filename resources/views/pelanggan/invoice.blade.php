@extends('layouts.katalog')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <span class="text-xs font-mono text-slate-400">INVOICE DIGITAL TOKCER</span>
            <h1 class="text-xl font-extrabold text-slate-800">{{ $pesanan->no_pesanan }}</h1>
            <p class="text-xs text-slate-500 mt-1">Pemesan: <strong>{{ $pesanan->pelanggan->nama }}</strong> • {{ \Carbon\Carbon::parse($pesanan->tanggal)->format('d M Y H:i') }}</p>
        </div>
        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $pesanan->status_pesanan === 'menunggu_pembayaran' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700' }}">
            {{ strtoupper(str_replace('_', ' ', $pesanan->status_pesanan)) }}
        </span>
    </div>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b text-slate-500 text-xs">
                <th class="py-2">Item & Kemasan</th>
                <th class="py-2 text-center">Qty</th>
                <th class="py-2 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($pesanan->detail as $det)
            <tr>
                <td class="py-3 font-medium">{{ $det->kemasan->barang->nama_barang }} ({{ $det->kemasan->nama_kemasan }})</td>
                <td class="py-3 text-center">{{ $det->qty }}</td>
                <td class="py-3 text-right font-semibold">Rp {{ number_format($det->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="border-t-2 font-extrabold text-base">
                <td colspan="2" class="py-4">TOTAL PEMBAYARAN</td>
                <td class="py-4 text-right text-emerald-700">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($pesanan->status_pesanan === 'menunggu_pembayaran')
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <p class="text-xs text-slate-600">Selesaikan pembayaran non-tunai via Midtrans Payment Gateway (FR-19) agar pesanan segera disiapkan oleh toko.</p>
            <form action="{{ route('pelanggan.simulasi-bayar', $pesanan->id_pesanan) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm">
                    💳 Bayar Sekarang / Simulasi Verifikasi Midtrans Lunas
                </button>
            </form>
        </div>
    @endif

    <div class="flex justify-between text-xs pt-2">
        <a href="{{ route('katalog.index') }}" class="text-slate-600 hover:underline">← Kembali ke Katalog</a>
        <a href="{{ route('pelanggan.pesanan') }}" class="text-emerald-600 font-semibold hover:underline">Lihat Riwayat Pesanan →</a>
    </div>
</div>
@endsection
