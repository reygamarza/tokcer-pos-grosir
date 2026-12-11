<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKas extends Model
{
    protected $table = 'kategori_kas';
    protected $primaryKey = 'id_kategori_kas';
    protected $fillable = ['nama_kategori'];

    public function kasLain()
    {
        return $this->hasMany(KasLain::class, 'id_kategori_kas', 'id_kategori_kas');
    }
}
