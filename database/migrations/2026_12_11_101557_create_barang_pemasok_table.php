<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_pemasok', function (Blueprint $table) {
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->cascadeOnDelete();
            $table->foreignId('id_pemasok')->constrained('pemasok', 'id_pemasok')->cascadeOnDelete();
            $table->decimal('harga_beli_terakhir', 15, 2)->default(0);
            $table->primary(['id_barang', 'id_pemasok']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_pemasok');
    }
};
