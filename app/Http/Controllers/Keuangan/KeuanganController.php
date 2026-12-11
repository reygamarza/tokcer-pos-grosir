<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pelunasan;
use App\Models\KategoriKas;
use App\Models\KasLain;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    // Halaman Kelola Utang, Piutang & Kas Operasional (FR-12, FR-13, FR-14)
    public function indexOperasional()
    {
        $piutangs = Tagihan::with(['penjualan.pelanggan', 'pelunasan'])
            ->where('jenis_tagihan', 'piutang')
            ->latest('id_tagihan')
            ->get();

        $utangs = Tagihan::with(['pembelian.pemasok', 'pelunasan'])
            ->where('jenis_tagihan', 'utang')
            ->latest('id_tagihan')
            ->get();

        $kategoriKas = KategoriKas::all();
        $kasLains = KasLain::with(['kategori', 'pengguna'])->latest('tanggal')->limit(15)->get();

        return view('keuangan.operasional', compact('piutangs', 'utangs', 'kategoriKas', 'kasLains'));
    }

    // Simpan Cicilan / Pelunasan Utang atau Piutang (FR-12 & FR-13)
    public function storePelunasan(Request $request, Tagihan $tagihan)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:1|max:' . $tagihan->sisa_tagihan,
            'metode'  => 'required|in:tunai,transfer',
            'tanggal' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $tagihan) {
            Pelunasan::create([
                'id_tagihan'  => $tagihan->id_tagihan,
                'id_pengguna' => Auth::id(),
                'tanggal'     => $request->tanggal,
                'nominal'     => $request->nominal,
                'metode'      => $request->metode,
            ]);

            $sisaBaru = $tagihan->sisa_tagihan - $request->nominal;
            $statusBaru = $sisaBaru <= 0 ? 'lunas' : 'cicilan';

            $tagihan->update([
                'sisa_tagihan' => max(0, $sisaBaru),
                'status'       => $statusBaru,
            ]);

            // Jika utang pembelian lunas, sinkronkan status di tabel pembelian
            if ($tagihan->jenis_tagihan === 'utang' && $statusBaru === 'lunas' && $tagihan->pembelian) {
                $tagihan->pembelian->update(['status_pembayaran' => 'lunas']);
            }
        });

        return back()->with('success', 'Pembayaran cicilan/pelunasan berhasil dicatat!');
    }

    // Simpan Pengeluaran Operasional / Pemasukan Lain (FR-14)
    public function storeKasLain(Request $request)
    {
        $request->validate([
            'id_kategori_kas' => 'required|exists:kategori_kas,id_kategori_kas',
            'jenis_kas'       => 'required|in:masuk,keluar',
            'tanggal'         => 'required|date',
            'keterangan'      => 'required|string|max:255',
            'nominal'         => 'required|numeric|min:1',
        ]);

        KasLain::create([
            'id_kategori_kas' => $request->id_kategori_kas,
            'id_pengguna'     => Auth::id(),
            'jenis_kas'       => $request->jenis_kas,
            'tanggal'         => $request->tanggal,
            'keterangan'      => $request->keterangan,
            'nominal'         => $request->nominal,
        ]);

        return back()->with('success', 'Catatan kas operasional berhasil disimpan!');
    }

    // Laporan Keuangan & Estimasi Laba/Rugi (FR-15)
    public function laporan(Request $request)
    {
        $dari = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        // 1. Total Omzet Penjualan Selesai
        $totalOmzet = Penjualan::whereBetween(DB::raw('DATE(tanggal)'), [$dari, $sampai])
            ->where('status', 'selesai')
            ->sum('total');

        // 2. Total HPP Terjual (berdasarkan snapshot hpp_saat_transaksi * qty)
        $totalHpp = DetailPenjualan::whereHas('penjualan', function ($q) use ($dari, $sampai) {
                $q->whereBetween(DB::raw('DATE(tanggal)'), [$dari, $sampai])
                  ->where('status', 'selesai');
            })
            ->sum(DB::raw('hpp_saat_transaksi * qty'));

        // 3. Laba Kotor Penjualan
        $labaKotor = $totalOmzet - $totalHpp;

        // 4. Pemasukan Lain & Biaya Operasional (KAS_LAIN)
        $pemasukanLain = KasLain::whereBetween('tanggal', [$dari, $sampai])->where('jenis_kas', 'masuk')->sum('nominal');
        $biayaOperasional = KasLain::whereBetween('tanggal', [$dari, $sampai])->where('jenis_kas', 'keluar')->sum('nominal');

        // 5. Estimasi Laba Bersih
        $labaBersih = ($labaKotor + $pemasukanLain) - $biayaOperasional;

        // 6. Total Piutang Berjalan & Utang Berjalan
        $totalPiutangBelumLunas = Tagihan::where('jenis_tagihan', 'piutang')->where('status', '!=', 'lunas')->sum('sisa_tagihan');
        $totalUtangBelumLunas = Tagihan::where('jenis_tagihan', 'utang')->where('status', '!=', 'lunas')->sum('sisa_tagihan');

        return view('keuangan.laporan', compact(
            'dari', 'sampai', 'totalOmzet', 'totalHpp', 'labaKotor',
            'pemasukanLain', 'biayaOperasional', 'labaBersih',
            'totalPiutangBelumLunas', 'totalUtangBelumLunas'
        ));
    }
}
