<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['kode_kategori', 'nama_kategori'];

    public static function generateKode(): string
    {
        $terakhir = self::where('kode_kategori', 'like', 'KAT-%')
            ->orderBy('id_kategori', 'desc')
            ->first();

        $urut = 1;
        if ($terakhir) {
            $bagian = explode('-', $terakhir->kode_kategori);
            $urut = isset($bagian[1]) ? ((int) $bagian[1]) + 1 : 1;
        }

        return 'KAT-' . str_pad($urut, 2, '0', STR_PAD_LEFT);
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_kategori', 'id_kategori');
    }
}
