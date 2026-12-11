<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Services\StokService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class RiwayatPenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with(['kasir', 'pelanggan', 'detail.kemasan.barang', 'tagihan'])
            ->latest('id_penjualan')
            ->paginate(15);

        return view('kasir.riwayat.index', compact('penjualans'));
    }

    // Batalkan / Void Transaksi Penjualan (Khusus Owner)
    public function voidTransaksi(Penjualan $penjualan)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user || !$user->hasRole('Owner')) {
            abort(403, 'Hanya Pemilik Toko (Owner) yang berwenang membatalkan transaksi.');
        }

        if ($penjualan->status === 'batal') {
            return back()->withErrors(['Transaksi ini sudah dibatalkan sebelumnya.']);
        }

        try {
            DB::transaction(function () use ($penjualan) {
                $stokService = app(StokService::class);

                // 1. Jika transaksi kredit/bon sudah dicicil, tolak pembatalan otomatis
                if ($penjualan->tagihan && $penjualan->tagihan->pelunasan()->exists()) {
                    throw new Exception('Transaksi bon ini sudah memiliki riwayat cicilan pembayaran dan tidak dapat di-void langsung.');
                }

                // 2. Kembalikan stok setiap item yang terjual ke gudang
                foreach ($penjualan->detail as $det) {
                    $qtyDasar = $det->qty * $det->kemasan->isi_per_kemasan;
                    $stokService->tambahStok(
                        $det->kemasan->id_barang,
                        $qtyDasar,
                        'void_penjualan',
                        $penjualan->id_penjualan,
                        Auth::id()
                    );
                }

                // 3. Hapus tagihan piutang jika transaksi bon belum dicicil
                if ($penjualan->tagihan) {
                    $penjualan->tagihan->delete();
                }

                // 4. Ubah status nota menjadi batal
                $penjualan->update(['status' => 'batal']);
            });

            return back()->with('success', "Nota {$penjualan->no_transaksi} berhasil DIBATALKAN (Void) & stok otomatis dikembalikan!");
        } catch (Exception $e) {
            return back()->withErrors([$e->getMessage()]);
        }
    }
}
