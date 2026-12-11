<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_lain', function (Blueprint $table) {
            $table->id('id_kas');
            $table->foreignId('id_kategori_kas')->constrained('kategori_kas', 'id_kategori_kas')->restrictOnDelete();
            $table->foreignId('id_pengguna')->constrained('users', 'id')->restrictOnDelete();
            $table->enum('jenis_kas', ['masuk', 'keluar']);
            $table->date('tanggal');
            $table->string('keterangan');
            $table->decimal('nominal', 15, 2);
            $table->string('bukti')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_lain');
    }
};
