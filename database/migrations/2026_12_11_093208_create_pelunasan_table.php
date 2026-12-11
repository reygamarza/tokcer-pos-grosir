<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelunasan', function (Blueprint $table) {
            $table->id('id_pelunasan');
            $table->foreignId('id_tagihan')->constrained('tagihan', 'id_tagihan')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('users', 'id')->restrictOnDelete();
            $table->date('tanggal');
            $table->decimal('nominal', 15, 2);
            $table->enum('metode', ['tunai', 'transfer'])->default('tunai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelunasan');
    }
};
