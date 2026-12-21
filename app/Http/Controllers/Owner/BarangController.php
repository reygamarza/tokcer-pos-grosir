<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\KemasanBarang;
use App\Models\AturanHargaGrosir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['kategori', 'kemasan', 'aturanGrosir']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_sku', 'like', "%{$search}%");
            });
        }

        if ($request->filter === 'menipis') {
            $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
        }

        $barangs = $query->latest('id_barang')->paginate(10);
        return view('owner.barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = KategoriBarang::all();
        return view('owner.barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'       => 'required|exists:kategori_barang,id_kategori',
            'kode_sku'          => 'nullable|string|max:50|unique:barang,kode_sku',
            'nama_barang'       => 'required|string|max:150',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'satuan'            => 'required|string|max:30',
            'hpp'               => 'required|numeric|min:0',
            'harga_jual'        => 'required|numeric|min:0',
            'stok_minimum'      => 'required|integer|min:0',
            'stok_saat_ini'     => 'required|integer|min:0',
            'barcode_satuan'    => 'nullable|string|max:50|unique:kemasan_barang,kode_barcode',
            // Opsional kemasan dus/pak
            'nama_kemasan_2'    => 'nullable|string|max:50',
            'isi_kemasan_2'     => 'nullable|integer|min:2',
            'harga_kemasan_2'   => 'nullable|numeric|min:0',
            'barcode_kemasan_2' => 'nullable|string|max:50|unique:kemasan_barang,kode_barcode',
            // Opsional aturan grosir satuan
            'grosir_qty_min'    => 'nullable|integer|min:2',
            'grosir_harga'      => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $pathGambar = null;
            if ($request->hasFile('gambar')) {
                $pathGambar = $request->file('gambar')->store('produk', 'public');
            }

            // Generate kode SKU otomatis jika dikosongkan
            $kodeSku = $request->kode_sku;
            if (empty($kodeSku)) {
                $kategori = KategoriBarang::findOrFail($request->id_kategori);
                $kodeSku = Barang::generateKode($kategori->nama_kategori);
            }

            $satuan = strtolower(trim($request->satuan));

            $barang = Barang::create([
                'id_kategori'   => $request->id_kategori,
                'kode_sku'      => $kodeSku,
                'nama_barang'   => $request->nama_barang,
                'gambar'        => $pathGambar,
                'satuan'        => $satuan,
                'hpp'           => $request->hpp,
                'harga_jual'    => $request->harga_jual,
                'stok_minimum'  => $request->stok_minimum,
                'stok_saat_ini' => $request->stok_saat_ini,
                'status_aktif'  => true,
            ]);

            $kemasanDasar = KemasanBarang::create([
                'id_barang'       => $barang->id_barang,
                'nama_kemasan'    => ucfirst($satuan) . ' (Satuan)',
                'kode_barcode'    => $request->barcode_satuan,
                'isi_per_kemasan' => 1,
                'harga_jual'      => $request->harga_jual,
            ]);

            // 3. Jika Diisi, Buat Kemasan 2 (Misal: Dus / Pak)
            if ($request->filled('nama_kemasan_2') && $request->filled('isi_kemasan_2') && $request->filled('harga_kemasan_2')) {
                KemasanBarang::create([
                    'id_barang'       => $barang->id_barang,
                    'nama_kemasan'    => $request->nama_kemasan_2,
                    'kode_barcode'    => $request->barcode_kemasan_2,
                    'isi_per_kemasan' => $request->isi_kemasan_2,
                    'harga_jual'      => $request->harga_kemasan_2,
                ]);
            }

            // 4. Jika Diisi, Buat Aturan Harga Grosir Bertingkat (FR-10)
            if ($request->filled('grosir_qty_min') && $request->filled('grosir_harga')) {
                AturanHargaGrosir::create([
                    'id_barang'    => $barang->id_barang,
                    'id_kemasan'   => $kemasanDasar->id_kemasan,
                    'qty_minimum'  => $request->grosir_qty_min,
                    'harga_grosir' => $request->grosir_harga,
                    'status_aktif' => true,
                ]);
            }
        });

        return redirect()->route('owner.barang.index')->with('success', 'Data barang, kemasan, dan aturan grosir berhasil disimpan!');
    }

    public function destroy(Barang $barang)
    {
        // Sesuai FR-01: Menonaktifkan barang (soft-deactivation) agar riwayat transaksi lama tidak rusak
        $barang->update(['status_aktif' => !$barang->status_aktif]);
        return back()->with('success', 'Status aktif barang berhasil diperbarui.');
    }

    public function edit(Barang $barang)
    {
        $barang->load(['kemasan.aturanGrosir']);
        $kategoris = KategoriBarang::all();
        return view('owner.barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_sku'                  => 'required|string|max:50|unique:barang,kode_sku,' . $barang->id_barang . ',id_barang',
            'nama_barang'               => 'required|string|max:200',
            'gambar'                    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'id_kategori'               => 'required|exists:kategori_barang,id_kategori',
            'satuan'                    => 'required|string|max:30',
            'hpp'                       => 'required|numeric|min:0',
            'stok_minimum'              => 'required|integer|min:0',
            'status_aktif'              => 'boolean',
            'kemasan'                   => 'required|array|min:1',
            'kemasan.*.nama_kemasan'    => 'required|string|max:50',
            'kemasan.*.isi_per_kemasan' => 'required|integer|min:1',
            'kemasan.*.harga_jual'      => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $barang) {
            $pathGambar = $barang->gambar;

            if ($request->hasFile('gambar')) {
                if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                    Storage::disk('public')->delete($barang->gambar);
                }

                $pathGambar = $request->file('gambar')->store('produk', 'public');
            }

            $barang->update([
                'kode_sku'     => $request->kode_sku,
                'nama_barang'  => $request->nama_barang,
                'gambar'       => $pathGambar,
                'id_kategori'  => $request->id_kategori,
                'satuan'       => strtolower(trim($request->satuan)),
                'hpp'          => $request->hpp,
                'stok_minimum' => $request->stok_minimum,
                'status_aktif' => $request->has('status_aktif'),
            ]);

            foreach ($request->kemasan as $idKemasan => $kmsData) {
                $kemasan = KemasanBarang::where('id_barang', $barang->id_barang)
                    ->where('id_kemasan', $idKemasan)
                    ->first();

                if ($kemasan) {
                    $kemasan->update([
                        'nama_kemasan'    => $kmsData['nama_kemasan'],
                        'kode_barcode'    => $kmsData['kode_barcode'] ?? null,
                        'isi_per_kemasan' => $kmsData['isi_per_kemasan'],
                        'harga_jual'      => $kmsData['harga_jual'],
                    ]);

                    // Update atau buat aturan grosir pada kemasan tersebut
                    if (!empty($kmsData['qty_minimum']) && !empty($kmsData['harga_grosir'])) {
                        AturanHargaGrosir::updateOrCreate(
                            [
                                'id_barang'  => $barang->id_barang,
                                'id_kemasan' => $kemasan->id_kemasan,
                            ],
                            [
                                'id_barang'    => $barang->id_barang,
                                'qty_minimum'  => $kmsData['qty_minimum'],
                                'harga_grosir' => $kmsData['harga_grosir'],
                                'status_aktif' => true,
                            ]
                        );
                    } else {
                        AturanHargaGrosir::where('id_kemasan', $kemasan->id_kemasan)->delete();
                    }
                }
            }
        });

        return redirect()->route('owner.barang.index')
            ->with('success', "Data barang {$barang->nama_barang} berhasil diperbarui!");
    }
}
