<?php

namespace Database\Seeders;

use App\Models\Pemasok;
use Illuminate\Database\Seeder;

class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        $pemasoks = [
            [
                'nama_pemasok' => 'PT Indomarco Adi Prima',
                'kontak'       => '081234567890',
                'alamat'       => 'Jl. Soekarno Hatta No. 45, Bandung',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'CV Sumber Sembako Jaya',
                'kontak'       => '082198765432',
                'alamat'       => 'Pasar Induk Caringin Blok C-12, Bandung',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'Agen Beras Cianjur Mandiri',
                'kontak'       => '081311223344',
                'alamat'       => 'Jl. Raya Kopo No. 118, Bandung',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'PT Wings Surya (Bandung)',
                'kontak'       => '022-6012345',
                'alamat'       => 'Kawasan Industri Cimareme Kav. 8, Bandung Barat',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'Distributor Aqua & Minuman Priangan',
                'kontak'       => '085722334455',
                'alamat'       => 'Jl. Terusan Buah Batu No. 89, Bandung',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'UD Telur Segar Lembang Jaya',
                'kontak'       => '087833445566',
                'alamat'       => 'Jl. Raya Lembang KM 12, Bandung Barat',
                'status_aktif' => true,
            ],
            [
                'nama_pemasok' => 'CV Karya Maju Bumbu & Pangan',
                'kontak'       => '081944556677',
                'alamat'       => 'Pasar Induk Gedebage Blok A-05, Bandung',
                'status_aktif' => true,
            ],
        ];

        foreach ($pemasoks as $p) {
            Pemasok::firstOrCreate(['nama_pemasok' => $p['nama_pemasok']], $p);
        }
    }
}
