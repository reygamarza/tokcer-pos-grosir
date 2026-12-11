<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usulan_reorder', function (Blueprint $table) {
            $table->id('id_usulan');
            $table->foreignId('id_pemasok')->constrained('pemasok', 'id_pemasok')->restrictOnDelete();
            $table->foreignId('id_penyetuju')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['draft', 'disetujui', 'ditolak'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usulan_reorder');
    }
};
