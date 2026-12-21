<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $kat = DB::table('kategori_barang')->pluck('id_kategori', 'nama_kategori');

        // Format: [kode_sku, kategori, nama_barang, satuan_dasar, hpp, harga_ecer, stok_min, stok_skrg, kemasan[], grosir[]]
        $items = [
            // --- SEMBAKO & BERAS ---
            ['BRS-001', 'Sembako & Beras', 'Beras Ramos Setra 1 Kg', 'kg', 13800, 15500, 50, 180,
                [['Karung 25 Kg', 25, 365000], ['Karung 5 Kg', 5, 75000]],
                [[10, 14800]]
            ],
            ['BRS-002', 'Sembako & Beras', 'Beras Pandan Wangi 1 Kg', 'kg', 15500, 17500, 40, 32, // Menipis
                [['Karung 25 Kg', 25, 415000]],
                [[10, 16800]]
            ],
            ['BRS-003', 'Sembako & Beras', 'Tepung Terigu Segitiga Biru 1 Kg', 'kg', 10200, 12000, 24, 96,
                [['Dus (12 Kg)', 12, 136000]],
                [[6, 11500]]
            ],
            ['BRS-004', 'Sembako & Beras', 'Tepung Terigu Cakra Kembar 1 Kg', 'kg', 11000, 13000, 20, 60,
                [['Dus (12 Kg)', 12, 148000]],
                [[6, 12300]]
            ],
            ['BRS-005', 'Sembako & Beras', 'Tepung Tapioka Rose Brand 500g', 'pcs', 6200, 7500, 20, 75,
                [['Bal (20 Pcs)', 20, 138000]],
                [[10, 7000]]
            ],

            // --- MINYAK & MARGARIN ---
            ['MYK-001', 'Minyak & Margarin', 'Minyakita Pouch 1 Liter', 'pcs', 15200, 16500, 48, 24, // Menipis
                [['Dus (12 Pouch)', 12, 192000]],
                [[6, 16000]]
            ],
            ['MYK-002', 'Minyak & Margarin', 'Minyak Goreng Bimoli Pouch 2L', 'pcs', 34500, 38000, 24, 60,
                [['Dus (6 Pouch)', 6, 222000]],
                [[3, 37000]]
            ],
            ['MYK-003', 'Minyak & Margarin', 'Minyak Goreng Sunco Pouch 2L', 'pcs', 35000, 38500, 24, 48,
                [['Dus (6 Pouch)', 6, 225000]],
                [[3, 37500]]
            ],
            ['MYK-004', 'Minyak & Margarin', 'Margarin Blue Band Sachet 200g', 'pcs', 8800, 10500, 30, 80,
                [['Dus (60 Pcs)', 60, 580000]],
                [[10, 9800]]
            ],

            // --- MI INSTAN & MAKANAN KERING ---
            ['MIE-001', 'Mi Instan & Makanan Kering', 'Indomie Goreng Original', 'pcs', 2850, 3500, 120, 480,
                [['Dus (40 Pcs)', 40, 124000]],
                [[10, 3200]]
            ],
            ['MIE-002', 'Mi Instan & Makanan Kering', 'Indomie Kuah Soto Mie', 'pcs', 2750, 3500, 80, 320,
                [['Dus (40 Pcs)', 40, 120000]],
                [[10, 3150]]
            ],
            ['MIE-003', 'Mi Instan & Makanan Kering', 'Indomie Kuah Ayam Bawang', 'pcs', 2750, 3500, 80, 60, // Menipis
                [['Dus (40 Pcs)', 40, 120000]],
                [[10, 3150]]
            ],
            ['MIE-004', 'Mi Instan & Makanan Kering', 'Mie Sedaap Goreng', 'pcs', 2800, 3500, 80, 240,
                [['Dus (40 Pcs)', 40, 122000]],
                [[10, 3150]]
            ],
            ['MIE-005', 'Mi Instan & Makanan Kering', 'Bihun Jagung Padamu 320g', 'pcs', 6800, 8500, 20, 65,
                [['Dus (20 Pcs)', 20, 155000]],
                [[5, 7900]]
            ],
            ['MIE-006', 'Mi Instan & Makanan Kering', 'Sarden ABC Tomat 155g', 'pcs', 8900, 11000, 24, 90,
                [['Dus (50 Pcs)', 50, 495000]],
                [[10, 10200]]
            ],

            // --- KOPI, TEH & GULA ---
            ['KPG-001', 'Kopi, Teh & Gula', 'Gula Pasir Gulaku Putih 1 Kg', 'kg', 16500, 18500, 40, 120,
                [['Dus (24 Kg)', 24, 425000]],
                [[5, 17800]]
            ],
            ['KPG-002', 'Kopi, Teh & Gula', 'Gula Pasir Lokal Curah 1 Kg', 'kg', 15800, 17500, 50, 35, // Menipis
                [['Karung 50 Kg', 50, 825000]],
                [[10, 16800]]
            ],
            ['KPG-003', 'Kopi, Teh & Gula', 'Kopi Kapal Api Special Mix Sachet', 'pcs', 1350, 2000, 100, 400,
                [['Renceng (10 Pcs)', 10, 16500], ['Dus (12 Renceng)', 120, 188000]],
                [[20, 1750]]
            ],
            ['KPG-004', 'Kopi, Teh & Gula', 'Kopi Good Day Cappuccino Sachet', 'pcs', 1800, 2500, 100, 300,
                [['Renceng (10 Pcs)', 10, 21000]],
                [[20, 2200]]
            ],
            ['KPG-005', 'Kopi, Teh & Gula', 'Teh Celup SariWangi Isi 25', 'pcs', 6200, 7500, 24, 72,
                [['Dus (48 Kotak)', 48, 325000]],
                [[10, 6900]]
            ],
            ['KPG-006', 'Kopi, Teh & Gula', 'Teh Tubruk Cap Botol 40g', 'pcs', 3500, 4500, 30, 90,
                [['Pak (10 Pcs)', 10, 40000]],
                [[10, 4100]]
            ],

            // --- MINUMAN KEMASAN ---
            ['MNM-001', 'Minuman Kemasan', 'Air Mineral Aqua Botol 600ml', 'pcs', 2300, 3500, 48, 192,
                [['Dus (24 Botol)', 24, 59000]],
                [[12, 2800]]
            ],
            ['MNM-002', 'Minuman Kemasan', 'Air Mineral Le Minerale 600ml', 'pcs', 2200, 3500, 48, 144,
                [['Dus (24 Botol)', 24, 57000]],
                [[12, 2700]]
            ],
            ['MNM-003', 'Minuman Kemasan', 'Teh Pucuk Harum 350ml', 'pcs', 2600, 4000, 48, 168,
                [['Dus (24 Botol)', 24, 68000]],
                [[12, 3200]]
            ],
            ['MNM-004', 'Minuman Kemasan', 'Kopi Golda Coffee Dolce Latte', 'pcs', 2500, 3500, 24, 96,
                [['Dus (12 Botol)', 12, 36000]],
                [[12, 3100]]
            ],
            ['MNM-005', 'Minuman Kemasan', 'Susu Bear Brand Kaleng 189ml', 'pcs', 8900, 10500, 30, 90,
                [['Dus (30 Kaleng)', 30, 288000]],
                [[10, 9700]]
            ],

            // --- SABUN & KEBERSIHAN ---
            ['SBN-001', 'Sabun & Kebersihan', 'Sabun Cuci Piring Sunlight 650ml', 'pcs', 11500, 14000, 24, 60,
                [['Dus (12 Pouch)', 12, 152000]],
                [[6, 13000]]
            ],
            ['SBN-002', 'Sabun & Kebersihan', 'Detergen Rinso Anti Noda 770g', 'pcs', 18500, 22000, 18, 45,
                [['Dus (12 Pcs)', 12, 245000]],
                [[6, 20800]]
            ],
            ['SBN-003', 'Sabun & Kebersihan', 'Sabun Mandi Lifebuoy Batang 70g', 'pcs', 3500, 4500, 36, 120,
                [['Pak (4 Pcs)', 4, 16500]],
                [[12, 4000]]
            ],
            ['SBN-004', 'Sabun & Kebersihan', 'Shampo Sunsilk Hitam Sachet', 'pcs', 750, 1000, 120, 480,
                [['Renceng (12 Pcs)', 12, 10500]],
                [[24, 900]]
            ],

            // --- BUMBU DAPUR ---
            ['BMB-001', 'Bumbu Dapur', 'Kecap Manis Bango Pouch 520ml', 'pcs', 20500, 24000, 18, 50,
                [['Dus (12 Pouch)', 12, 268000]],
                [[6, 22800]]
            ],
            ['BMB-002', 'Bumbu Dapur', 'Saus Sambal ABC Botol 335ml', 'pcs', 12200, 15000, 18, 42,
                [['Dus (24 Botol)', 24, 325000]],
                [[6, 14000]]
            ],
            ['BMB-003', 'Bumbu Dapur', 'Royco Rasa Ayam Sachet 8g', 'pcs', 380, 500, 200, 600,
                [['Renceng (12 Pcs)', 12, 5200]],
                [[24, 450]]
            ],
            ['BMB-004', 'Bumbu Dapur', 'Garam Beryodium Cap Kapal 250g', 'pcs', 2400, 3500, 40, 100,
                [['Bal (40 Pcs)', 40, 115000]],
                [[10, 3000]]
            ],

            // --- TELUR & SUSU ---
            ['TLS-001', 'Telur & Susu', 'Telur Ayam Ras Segar 1 Kg', 'kg', 25500, 28500, 30, 15, // Menipis
                [['Ikat (15 Kg)', 15, 405000]],
                [[5, 27200]]
            ],
            ['TLS-002', 'Telur & Susu', 'Susu Kental Manis Frisian Flag Kaleng', 'pcs', 10800, 13000, 24, 72,
                [['Dus (48 Kaleng)', 48, 575000]],
                [[12, 12200]]
            ],
        ];

        foreach ($items as [$sku, $namaKat, $namaBarang, $satuan, $hpp, $hargaEcer, $stokMin, $stokSkrg, $kemasans, $grosirs]) {
            $idBarang = DB::table('barang')->where('kode_sku', $sku)->value('id_barang');

            if (!$idBarang) {
                $idBarang = DB::table('barang')->insertGetId([
                    'id_kategori'   => $kat[$namaKat],
                    'kode_sku'      => $sku,
                    'nama_barang'   => $namaBarang,
                    'satuan'        => $satuan,
                    'hpp'           => $hpp,
                    'harga_jual'    => $hargaEcer,
                    'stok_minimum'  => $stokMin,
                    'stok_saat_ini' => $stokSkrg,
                    'status_aktif'  => true,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }

            // 1. Kemasan satuan dasar (isi 1)
            $namaSatuanDasar = ucfirst($satuan);
            DB::table('kemasan_barang')->updateOrInsert(
                ['id_barang' => $idBarang, 'nama_kemasan' => $namaSatuanDasar],
                [
                    'isi_per_kemasan' => 1,
                    'harga_jual'      => $hargaEcer,
                    'updated_at'      => $now,
                    'created_at'      => $now,
                ]
            );

            // 2. Kemasan grosir (Dus / Renceng / Karung / Bal)
            foreach ($kemasans as [$namaKemasan, $isi, $hargaKemasan]) {
                DB::table('kemasan_barang')->updateOrInsert(
                    ['id_barang' => $idBarang, 'nama_kemasan' => $namaKemasan],
                    [
                        'isi_per_kemasan' => $isi,
                        'harga_jual'      => $hargaKemasan,
                        'updated_at'      => $now,
                        'created_at'      => $now,
                    ]
                );
            }

            // 3. Aturan harga grosir bertingkat (untuk satuan dasar)
            $idKemasanDasar = DB::table('kemasan_barang')
                ->where('id_barang', $idBarang)
                ->where('isi_per_kemasan', 1)
                ->value('id_kemasan');

            foreach ($grosirs as [$qtyMin, $hargaGrosir]) {
                DB::table('aturan_harga_grosir')->updateOrInsert(
                    [
                        'id_barang'   => $idBarang,
                        'id_kemasan'  => $idKemasanDasar,
                        'qty_minimum' => $qtyMin,
                    ],
                    [
                        'harga_grosir'    => $hargaGrosir,
                        'tanggal_berlaku' => $now->toDateString(),
                        'status_aktif'    => true,
                        'updated_at'      => $now,
                        'created_at'      => $now,
                    ]
                );
            }
        }
    }
}
