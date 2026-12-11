<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->foreignId('id_pembelian')->nullable()->constrained('pembelian', 'id_pembelian')->cascadeOnDelete();
            $table->foreignId('id_penjualan')->nullable()->constrained('penjualan', 'id_penjualan')->cascadeOnDelete();
            $table->enum('jenis_tagihan', ['utang', 'piutang']);
            $table->decimal('total_tagihan', 15, 2);
            $table->decimal('sisa_tagihan', 15, 2);
            $table->date('jatuh_tempo')->nullable();
            $table->enum('status', ['belum_lunas', 'cicilan', 'lunas'])->default('belum_lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
