<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_penjualan')->nullable()->constrained('penjualan', 'id_penjualan')->cascadeOnDelete();
            $table->foreignId('id_pesanan')->nullable()->constrained('pesanan_online', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_pembelian')->nullable()->constrained('pembelian', 'id_pembelian')->cascadeOnDelete();
            $table->dateTime('tanggal');
            $table->decimal('nominal', 15, 2);
            $table->string('metode', 50); // tunai, midtrans_snap, qris, transfer
            $table->enum('status_pembayaran', ['pending', 'berhasil', 'gagal', 'kadaluarsa'])->default('pending');
            $table->string('referensi_gateway')->nullable(); // Snap Token / Order ID Midtrans
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
