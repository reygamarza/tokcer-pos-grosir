<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\PesananOnline;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        // 1. KPI Hari Ini
        $omzetHariIni = Penjualan::whereDate('tanggal', $hariIni)
            ->where('status', 'selesai')
            ->sum('total');

        $transaksiHariIni = Penjualan::whereDate('tanggal', $hariIni)
            ->where('status', 'selesai')
            ->count();

        $pesananOnlineBaru = PesananOnline::whereIn('status_pesanan', ['diproses', 'siap_diambil'])->count();

        // 2. Alert Stok Kritis & Piutang Jatuh Tempo
        $daftarStokKritis = Barang::with('kategori')
            ->whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->where('status_aktif', true)
            ->orderBy('stok_saat_ini')
            ->limit(6)
            ->get();

        $stokMenipisCount = Barang::whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->where('status_aktif', true)
            ->count();

        $piutangAktif = Tagihan::where('jenis_tagihan', 'piutang')
            ->where('status', '!=', 'lunas')
            ->sum('sisa_tagihan');

        // 3. Data Grafik Tren Omzet 7 Hari Terakhir (Chart.js)
        $chartLabels = [];
        $chartOmzet = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $chartLabels[] = $tanggal->format('d M');

            $omzetPos = Penjualan::whereDate('tanggal', $tanggal)
                ->where('status', 'selesai')
                ->sum('total');

            $omzetOnline = PesananOnline::whereDate('tanggal', $tanggal)
                ->whereIn('status_pesanan', ['diproses', 'siap_diambil', 'selesai'])
                ->sum('total');

            $chartOmzet[] = (float) ($omzetPos + $omzetOnline);
        }

        // 4. Top 5 Produk Terlaris (dalam satuan dasar)
        $produkTerlaris = DetailPenjualan::select(
                'barang.nama_barang',
                'barang.satuan',
                DB::raw('SUM(detail_penjualan.qty * kemasan_barang.isi_per_kemasan) as total_terjual'),
                DB::raw('SUM(detail_penjualan.subtotal) as total_omzet')
            )
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('kemasan_barang', 'detail_penjualan.id_kemasan', '=', 'kemasan_barang.id_kemasan')
            ->join('barang', 'kemasan_barang.id_barang', '=', 'barang.id_barang')
            ->where('penjualan.status', 'selesai')
            ->groupBy('barang.id_barang', 'barang.nama_barang', 'barang.satuan')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'omzetHariIni',
            'transaksiHariIni',
            'pesananOnlineBaru',
            'stokMenipisCount',
            'daftarStokKritis',
            'piutangAktif',
            'chartLabels',
            'chartOmzet',
            'produkTerlaris'
        ));
    }
}
