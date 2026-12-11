<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_online', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pelanggan')->constrained('pelanggan', 'id_pelanggan')->restrictOnDelete();
            $table->string('no_pesanan', 50)->unique();
            $table->dateTime('tanggal');
            $table->decimal('total', 15, 2);
            $table->enum('status_pesanan', ['menunggu_pembayaran', 'diproses', 'siap_diambil', 'selesai', 'batal'])->default('menunggu_pembayaran');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_online');
    }
};
