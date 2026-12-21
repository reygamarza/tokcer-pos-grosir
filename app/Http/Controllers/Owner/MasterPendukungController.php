<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\KategoriBarang;
use App\Models\Pemasok;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class MasterPendukungController extends Controller
{
    // === KATEGORI & PEMASOK (FR-02 & FR-03) ===
    public function indexMaster()
    {
        $kategoris = KategoriBarang::withCount('barang')->latest('id_kategori')->get();
        $pemasoks = Pemasok::latest('id_pemasok')->get();

        return view('owner.master-pendukung.index', compact('kategoris', 'pemasoks'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'kode_kategori' => 'nullable|string|max:20|unique:kategori_barang,kode_kategori',
            'nama_kategori' => 'required|string|max:100',
        ]);

        $kodeKategori = $request->kode_kategori ?: KategoriBarang::generateKode();

        KategoriBarang::create([
            'kode_kategori' => strtoupper(trim($kodeKategori)),
            'nama_kategori' => trim($request->nama_kategori),
        ]);

        return back()->with('success', "Kategori barang ({$kodeKategori}) berhasil ditambahkan!");
    }

    public function destroyKategori(KategoriBarang $kategori)
    {
        if ($kategori->barang()->exists()) {
            return back()->withErrors(['Kategori tidak dapat dihapus karena masih memiliki data barang.']);
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storePemasok(Request $request)
    {
        $request->validate([
            'nama_pemasok' => 'required|string|max:150',
            'kontak'       => 'nullable|string|max:50',
            'alamat'       => 'nullable|string',
        ]);

        Pemasok::create([
            'nama_pemasok' => $request->nama_pemasok,
            'kontak'       => $request->kontak,
            'alamat'       => $request->alamat,
            'status_aktif' => true,
        ]);

        return back()->with('success', 'Data pemasok baru berhasil disimpan!');
    }

    public function togglePemasok(Pemasok $pemasok)
    {
        $pemasok->update(['status_aktif' => !$pemasok->status_aktif]);
        return back()->with('success', 'Status pemasok diperbarui.');
    }

    // === AUDIT TRAIL (FR-22 & NFR-10) ===
    public function indexAudit()
    {
        $logs = Activity::with('causer')->latest()->paginate(20);
        return view('owner.audit.index', compact('logs'));
    }
}
