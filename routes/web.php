<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Gudang\OpnameReturController;
use App\Http\Controllers\Gudang\ReorderController;
use App\Http\Controllers\Gudang\StokController;
use App\Http\Controllers\Kasir\PesananOnlineTokoController;
use App\Http\Controllers\Kasir\RiwayatPenjualanController;
use App\Http\Controllers\Keuangan\KeuanganController;
use App\Http\Controllers\Owner\BarangController;
use App\Http\Controllers\Owner\MasterPendukungController;
use App\Http\Controllers\Owner\PelangganController;
use App\Http\Controllers\Owner\UserController;
use App\Http\Controllers\Pelanggan\MidtransCallbackController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Gudang\FormPembelian;
use App\Livewire\Kasir\PosKasir;
use App\Livewire\Katalog\WebKatalog;
use App\Models\Penjualan;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN PUBLIK & KATALOG PELANGGAN (FR-17)
Route::get('/', WebKatalog::class)->name('katalog.index');

// 2. DASHBOARD INTERNAL (Semua staf internal toko)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:Owner|Kasir|Gudang|Finance'])
    ->name('dashboard');

// 3. MODUL OWNER (Data Master, Harga Grosir, Manajemen User, Audit Trail)
Route::middleware(['auth', 'role:Owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::resource('barang', BarangController::class)->except(['show', 'edit', 'update']);

    Route::get('/master-pendukung', [MasterPendukungController::class, 'indexMaster'])->name('master.index');
    Route::post('/kategori', [MasterPendukungController::class, 'storeKategori'])->name('kategori.store');
    Route::delete('/kategori/{kategori}', [MasterPendukungController::class, 'destroyKategori'])->name('kategori.destroy');
    Route::post('/pemasok', [MasterPendukungController::class, 'storePemasok'])->name('pemasok.store');
    Route::patch('/pemasok/{pemasok}/toggle', [MasterPendukungController::class, 'togglePemasok'])->name('pemasok.toggle');

    Route::get('/audit-trail', [MasterPendukungController::class, 'indexAudit'])->name('audit.index');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::patch('/pengguna/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');
    Route::patch('/pengguna/{user}/status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::resource('barang', BarangController::class)->except(['show']);

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::patch('/pelanggan/{pelanggan}/kredit', [PelangganController::class, 'updateKredit'])->name('pelanggan.update-kredit');
});

// 4. MODUL KASIR POS (FR-06, FR-07, FR-08)
Route::middleware(['auth', 'role:Owner|Kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/', PosKasir::class)->name('pos');
    Route::get('/struk/{penjualan}', function (Penjualan $penjualan) {
        $penjualan->load(['kasir', 'detail.kemasan.barang']);
        return view('kasir.struk', compact('penjualan'));
    })->name('struk');

    Route::get('/pesanan-online', [PesananOnlineTokoController::class, 'index'])->name('pesanan-online.index');
    Route::patch('/pesanan-online/{pesanan}/status', [PesananOnlineTokoController::class, 'updateStatus'])->name('pesanan-online.status');

    Route::get('/riwayat', [RiwayatPenjualanController::class, 'index'])->name('riwayat.index');
    Route::patch('/riwayat/{penjualan}/void', [RiwayatPenjualanController::class, 'voidTransaksi'])->name('riwayat.void');
});

// 5. MODUL GUDANG & STOK (FR-04, FR-05, FR-20, FR-21, FR-24)
Route::middleware(['auth', 'role:Owner|Gudang'])->prefix('gudang')->name('gudang.')->group(function () {
    Route::get('/pembelian', [StokController::class, 'indexPembelian'])->name('pembelian.index');
    Route::get('/pembelian/tambah', FormPembelian::class)->name('pembelian.create');
    Route::get('/mutasi-stok', [StokController::class, 'indexMutasi'])->name('mutasi.index');

    Route::get('/opname-retur', [OpnameReturController::class, 'index'])->name('opname-retur.index');
    Route::post('/opname', [OpnameReturController::class, 'storeOpname'])->name('opname.store');
    Route::post('/retur', [OpnameReturController::class, 'storeRetur'])->name('retur.store');

    Route::get('/reorder', [ReorderController::class, 'index'])->name('reorder.index');
    Route::post('/reorder', [ReorderController::class, 'store'])->name('reorder.store');
    Route::patch('/reorder/{usulan}/keputusan', [ReorderController::class, 'keputusanOwner'])->name('reorder.keputusan');

    Route::get('/pesanan-online', [PesananOnlineTokoController::class, 'index'])->name('pesanan-online.index');
    Route::patch('/pesanan-online/{pesanan}/status', [PesananOnlineTokoController::class, 'updateStatus'])->name('pesanan-online.status');
});

// 6. MODUL KEUANGAN (FR-11 s/d FR-15)
Route::middleware(['auth', 'role:Owner|Finance'])->prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/operasional', [KeuanganController::class, 'indexOperasional'])->name('operasional');
    Route::post('/pelunasan/{tagihan}', [KeuanganController::class, 'storePelunasan'])->name('pelunasan.store');
    Route::post('/kas-lain', [KeuanganController::class, 'storeKasLain'])->name('kas.store');
    Route::get('/laporan', [KeuanganController::class, 'laporan'])->name('laporan');
});

// Webhook Midtrans (Bebas CSRF, diakses server Midtrans)
Route::post('/midtrans/webhook', [MidtransCallbackController::class, 'webhook'])->name('midtrans.webhook');

// 7. MODUL PELANGGAN ONLINE (FR-18, FR-19)
Route::middleware(['auth', 'role:Pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/pesanan', [MidtransCallbackController::class, 'indexPesanan'])->name('pesanan');
    Route::get('/invoice/{pesanan}', [MidtransCallbackController::class, 'showInvoice'])->name('invoice');
    Route::post('/invoice/{pesanan}/simulasi-bayar', [MidtransCallbackController::class, 'simulasiBayarSukses'])->name('simulasi-bayar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
