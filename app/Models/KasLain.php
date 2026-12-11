<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasLain extends Model
{
    protected $table = 'kas_lain';
    protected $primaryKey = 'id_kas';
    protected $fillable = ['id_kategori_kas', 'id_pengguna', 'jenis_kas', 'tanggal', 'keterangan', 'nominal', 'bukti'];

    public function kategori()
    {
        return $this->belongsTo(KategoriKas::class, 'id_kategori_kas', 'id_kategori_kas');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }
}
