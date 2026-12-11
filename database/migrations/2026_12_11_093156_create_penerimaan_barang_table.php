<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerimaan_barang', function (Blueprint $table) {
            $table->id('id_penerimaan');
            $table->foreignId('id_pembelian')->constrained('pembelian', 'id_pembelian')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('users', 'id')->restrictOnDelete();
            $table->date('tanggal_terima');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerimaan_barang');
    }
};
