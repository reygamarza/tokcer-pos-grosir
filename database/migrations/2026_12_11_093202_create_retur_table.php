<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retur', function (Blueprint $table) {
            $table->id('id_retur');
            $table->foreignId('id_pengguna')->constrained('users', 'id')->restrictOnDelete();
            $table->date('tanggal');
            $table->enum('jenis_retur', ['dari_pelanggan', 'ke_pemasok']);
            $table->unsignedBigInteger('id_referensi_transaksi')->nullable();
            $table->text('alasan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur');
    }
};
