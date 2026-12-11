<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\UsulanReorder;
use App\Models\DetailUsulanReorder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReorderController extends Controller
{
    public function index()
    {
        $usulans = UsulanReorder::with(['pemasok', 'penyetuju', 'detail.barang'])
            ->latest('id_usulan')
            ->paginate(10);

        $pemasoks = Pemasok::where('status_aktif', true)->get();

        // Barang yang stoknya menyentuh/di bawah stok minimum sebagai saran otomatis (FR-16 & FR-24)
        $barangMenipis = Barang::whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->where('status_aktif', true)
            ->get();

        $semuaBarang = Barang::where('status_aktif', true)->orderBy('nama_barang')->get();

        return view('gudang.reorder.index', compact('usulans', 'pemasoks', 'barangMenipis', 'semuaBarang'));
    }

    // Gudang membuat Draft Usulan Reorder (FR-24)
    public function store(Request $request)
    {
        $request->validate([
            'id_pemasok'    => 'required|exists:pemasok,id_pemasok',
            'id_barang'     => 'required|exists:barang,id_barang',
            'jumlah_usulan' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $usulan = UsulanReorder::create([
                'id_pemasok' => $request->id_pemasok,
                'tanggal'    => now()->toDateString(),
                'status'     => 'draft',
            ]);

            DetailUsulanReorder::create([
                'id_usulan'     => $usulan->id_usulan,
                'id_barang'     => $request->id_barang,
                'jumlah_usulan' => $request->jumlah_usulan,
            ]);
        });

        return back()->with('success', 'Draft usulan pembelian ulang berhasil dibuat & menunggu persetujuan Owner!');
    }

    // Persetujuan / Penolakan Manual Khusus Owner (FR-24 & Batasan Perancangan No. 4)
    public function keputusanOwner(Request $request, UsulanReorder $usulan)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user || !$user->hasRole('Owner')) {
            abort(403, 'Hanya Pemilik Toko (Owner) yang berwenang menyetujui usulan reorder.');
        }

        $request->validate([
            'keputusan' => 'required|in:disetujui,ditolak',
        ]);

        if ($usulan->status !== 'draft') {
            return back()->withErrors(['Usulan ini sudah diputuskan sebelumnya.']);
        }

        $usulan->update([
            'status'       => $request->keputusan,
            'id_penyetuju' => Auth::id(),
        ]);

        $pesan = $request->keputusan === 'disetujui'
            ? 'Usulan reorder DISETUJUI! Silakan lanjutkan ke pemesanan pemasok.'
            : 'Usulan reorder DITOLAK.';

        return back()->with('success', $pesan);
    }
}
