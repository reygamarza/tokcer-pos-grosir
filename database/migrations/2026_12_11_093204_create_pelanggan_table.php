<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->foreignId('id_pengguna')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('kontak', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_kredit', ['diizinkan', 'tidak'])->default('tidak');
            $table->decimal('batas_kredit', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
