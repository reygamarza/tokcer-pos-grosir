<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\PesananOnline;
use Illuminate\Http\Request;

class PesananOnlineTokoController extends Controller
{
    public function index()
    {
        $pesanans = PesananOnline::with(['pelanggan', 'detail.kemasan.barang', 'pembayaran'])
            ->latest('id_pesanan')
            ->paginate(12);

        return view('kasir.pesanan-online.index', compact('pesanans'));
    }

    public function updateStatus(Request $request, PesananOnline $pesanan)
    {
        $request->validate([
            'status_pesanan' => 'required|in:diproses,siap_diambil,selesai,batal',
        ]);

        // Cegah pesanan yang belum dibayar langsung diubah jadi siap diambil
        if ($pesanan->status_pesanan === 'menunggu_pembayaran' && in_array($request->status_pesanan, ['siap_diambil', 'selesai'])) {
            return back()->withErrors(['Pesanan belum dibayar oleh pelanggan!']);
        }

        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
        ]);

        return back()->with('success', "Status pesanan {$pesanan->no_pesanan} diperbarui menjadi " . strtoupper(str_replace('_', ' ', $request->status_pesanan)));
    }
}
