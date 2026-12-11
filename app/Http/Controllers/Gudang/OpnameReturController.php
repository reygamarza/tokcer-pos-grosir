<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\StokOpname;
use App\Models\DetailStokOpname;
use App\Models\Retur;
use App\Models\DetailRetur;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class OpnameReturController extends Controller
{
    public function index()
    {
        $barangs = Barang::where('status_aktif', true)->orderBy('nama_barang')->get();
        $opnames = StokOpname::with(['pengguna', 'detail.barang'])->latest('id_opname')->limit(10)->get();
        $returs = Retur::with(['pengguna', 'detail.barang'])->latest('id_retur')->limit(10)->get();

        return view('gudang.opname-retur.index', compact('barangs', 'opnames', 'returs'));
    }

    // Simpan Hasil Stok Opname (FR-20)
    public function storeOpname(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date',
            'id_barang'  => 'required|exists:barang,id_barang',
            'stok_fisik' => 'required|integer|min:0',
            'alasan'     => 'required|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $stokService = app(StokService::class);
                $barang = Barang::findOrFail($request->id_barang);

                $stokSistem = $barang->stok_saat_ini;
                $stokFisik = (int) $request->stok_fisik;
                $selisih = $stokFisik - $stokSistem;

                if ($selisih === 0) {
                    throw new Exception("Stok fisik sama dengan stok sistem ({$stokSistem} {$barang->satuan}). Tidak ada selisih untuk disesuaikan.");
                }

                $opname = StokOpname::create([
                    'id_pengguna' => Auth::id(),
                    'tanggal'     => $request->tanggal,
                    'catatan'     => $request->alasan,
                ]);

                DetailStokOpname::create([
                    'id_opname'   => $opname->id_opname,
                    'id_barang'   => $barang->id_barang,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik'  => $stokFisik,
                    'selisih'     => $selisih,
                    'alasan'      => $request->alasan,
                ]);

                // Sesuaikan stok via StokService agar tercatat di mutasi_stok (FR-09)
                if ($selisih > 0) {
                    $stokService->tambahStok($barang->id_barang, $selisih, 'opname', $opname->id_opname, Auth::id());
                } else {
                    $stokService->kurangiStok($barang->id_barang, abs($selisih), 'opname', $opname->id_opname, Auth::id());
                }
            });

            return back()->with('success', 'Penyesuaian Stok Opname berhasil dicatat & mutasi stok diperbarui!');
        } catch (Exception $e) {
            return back()->withErrors([$e->getMessage()]);
        }
    }

    // Simpan Retur Barang (FR-21)
    public function storeRetur(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'jenis_retur' => 'required|in:dari_pelanggan,ke_pemasok',
            'id_barang'   => 'required|exists:barang,id_barang',
            'qty'         => 'required|integer|min:1',
            'alasan'      => 'required|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $stokService = app(StokService::class);

                $retur = Retur::create([
                    'id_pengguna' => Auth::id(),
                    'tanggal'     => $request->tanggal,
                    'jenis_retur' => $request->jenis_retur,
                    'alasan'      => $request->alasan,
                ]);

                DetailRetur::create([
                    'id_retur'   => $retur->id_retur,
                    'id_barang'  => $request->id_barang,
                    'qty'        => $request->qty,
                    'keterangan' => $request->alasan,
                ]);

                // Jika retur dari pelanggan -> stok bertambah (+); jika retur ke pemasok -> stok berkurang (-)
                if ($request->jenis_retur === 'dari_pelanggan') {
                    $stokService->tambahStok($request->id_barang, $request->qty, 'retur', $retur->id_retur, Auth::id());
                } else {
                    $stokService->kurangiStok($request->id_barang, $request->qty, 'retur', $retur->id_retur, Auth::id());
                }
            });

            return back()->with('success', 'Transaksi retur barang berhasil dicatat & stok otomatis disesuaikan!');
        } catch (Exception $e) {
            return back()->withErrors([$e->getMessage()]);
        }
    }
}
