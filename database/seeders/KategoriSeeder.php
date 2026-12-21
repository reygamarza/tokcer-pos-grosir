<?php

namespace Database\Seeders;

use App\Models\KategoriBarang;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Sembako & Beras',
            'Minyak & Margarin',
            'Mi Instan & Makanan Kering',
            'Kopi, Teh & Gula',
            'Minuman Kemasan',
            'Sabun & Kebersihan',
            'Bumbu Dapur',
            'Telur & Susu',
        ];

        foreach ($kategoris as $nama) {
            if (!KategoriBarang::where('nama_kategori', $nama)->exists()) {
                KategoriBarang::create([
                    'kode_kategori' => KategoriBarang::generateKode(),
                    'nama_kategori' => $nama,
                ]);
            }
        }
    }
}
