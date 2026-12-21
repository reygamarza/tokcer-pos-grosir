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
        // 1. Kategori Kas Operasional
        $kategoriKas = [
            'Listrik, Air & Internet Toko',
            'Plastik Kresek, Lakban & Perlengkapan',
            'Gaji & Uang Makan Karyawan',
            'Transportasi & Bongkar Muat',
            'Perawatan & Perbaikan Toko',
            'Kebersihan & Keamanan Lingkungan',
            'Pemasukan Lain-lain (Kardus Bekas, dll)',
            'Cashback / Rabat Distributor',
        ];

        foreach ($kategoriKas as $nama) {
            KategoriKas::firstOrCreate(['nama_kategori' => $nama]);
        }

        // 2. Data Pelanggan Grosir / Langganan Bon (nyambung ke UserSeeder)
        $userUjang = User::where('username', 'mang_ujang')->first();
        $userYanti = User::where('username', 'bu_yanti')->first();

        $pelanggans = [
            [
                'nama'          => 'Warung Mang Ujang',
                'id_pengguna'   => $userUjang?->id,
                'kontak'        => '081322445566',
                'alamat'        => 'Jl. Ranca Bayongbong No. 14, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 5000000,
            ],
            [
                'nama'          => 'Kios Bu Yanti',
                'id_pengguna'   => $userYanti?->id,
                'kontak'        => '085799887766',
                'alamat'        => 'Komplek Pendidikan Blok B, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 3000000,
            ],
            [
                'nama'          => 'Warung Kelontong Bu Siti',
                'id_pengguna'   => null,
                'kontak'        => '081211998877',
                'alamat'        => 'Jl. Cibaduyut Lama No. 23, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 4000000,
            ],
            [
                'nama'          => 'Kantin Sekolah Pak Dedi',
                'id_pengguna'   => null,
                'kontak'        => '085233441122',
                'alamat'        => 'Jl. Terusan Kopo No. 88, Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 2500000,
            ],
            [
                'nama'          => 'Toko Berkah Jaya (Pak Haji)',
                'id_pengguna'   => null,
                'kontak'        => '081877665544',
                'alamat'        => 'Jl. Sayati Hilir No. 5, Margahayu',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 7500000,
            ],
            [
                'nama'          => 'Warung Kopi Kang Asep',
                'id_pengguna'   => null,
                'kontak'        => '089655443322',
                'alamat'        => 'Jl. Bojongsoang No. 41, Kab. Bandung',
                'status_kredit' => 'diizinkan',
                'batas_kredit'  => 1500000,
            ],
            [
                'nama'          => 'Warteg Mbak Sri',
                'id_pengguna'   => null,
                'kontak'        => '087712345678',
                'alamat'        => 'Jl. Sukabirus No. 19, Dayeuhkolot',
                'status_kredit' => 'tidak',
                'batas_kredit'  => 0,
            ],
            [
                'nama'          => 'Pelanggan Umum (Tunai)',
                'id_pengguna'   => null,
                'kontak'        => '-',
                'alamat'        => '-',
                'status_kredit' => 'tidak',
                'batas_kredit'  => 0,
            ],
        ];

        foreach ($pelanggans as $data) {
            Pelanggan::updateOrCreate(['nama' => $data['nama']], $data);
        }
    }
}
