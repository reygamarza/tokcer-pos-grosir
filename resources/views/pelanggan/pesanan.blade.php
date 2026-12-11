@extends('layouts.katalog')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-lg font-bold text-slate-800 mb-4">Riwayat Pesanan Online Saya</h1>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50 border-b text-slate-600">
                    <th class="py-3 px-4">No. Pesanan</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4 text-right">Total</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($pesanans as $p)
                <tr>
                    <td class="py-3 px-4 font-mono font-bold">{{ $p->no_pesanan }}</td>
                    <td class="py-3 px-4 text-xs">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y H:i') }}</td>
                    <td class="py-3 px-4 text-right font-bold">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    <td class="py-3 px-4 text-center">
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100">
                            {{ strtoupper(str_replace('_', ' ', $p->status_pesanan)) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('pelanggan.invoice', $p->id_pesanan) }}" class="text-xs text-emerald-600 font-semibold hover:underline">Lihat Invoice</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
