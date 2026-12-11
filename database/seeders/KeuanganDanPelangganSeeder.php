<?php

namespace Database\Seeders;

use App\Models\KategoriKas;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KeuanganDanPelangganSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Kas Operasional (FR-14)
        $kategoriKas = [
            'Listrik, Air & Internet Toko',
            'Plastik Kresek, Lakban & Perlengkapan',
            'Gaji & Uang Makan Karyawan',
            'Transportasi & Bongkar Muat',
            'Pemasukan Lain-lain (Kardus Bekas, dll)',
        ];

        foreach ($kategoriKas as $nama) {
            KategoriKas::firstOrCreate(['nama_kategori' => $nama]);
        }

        // 2. Data Pelanggan Grosir / Langganan Bon (FR-11)
        $userPelanggan = User::where('username', 'pelanggan')->first();

        Pelanggan::firstOrCreate(
            ['nama' => 'Warung Kelontong Bu Siti'],
            [
                'id_pengguna'   => $userPelanggan?->id,
                'kontak'        => '081322445566',
                'alamat'        => 'Jl. Ranca Bayongbong No. 14, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 5000000, // Plafon bon Rp 5 juta
            ]
        );

        Pelanggan::firstOrCreate(
            ['nama' => 'Kantin Sekolah Pak Dedi'],
            [
                'kontak'        => '085799887766',
                'alamat'        => 'Komplek Pendidikan Blok B, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 2500000,
            ]
        );
    }
}
