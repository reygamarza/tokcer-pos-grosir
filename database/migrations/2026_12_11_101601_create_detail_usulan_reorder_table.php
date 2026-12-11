<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_usulan_reorder', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_usulan')->constrained('usulan_reorder', 'id_usulan')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->restrictOnDelete();
            $table->integer('jumlah_usulan'); // Dalam satuan dasar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_usulan_reorder');
    }
};
