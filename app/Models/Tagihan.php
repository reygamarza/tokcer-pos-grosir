<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $fillable = [
        'id_pembelian', 'id_penjualan', 'jenis_tagihan',
        'total_tagihan', 'sisa_tagihan', 'jatuh_tempo', 'status'
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function pelunasan()
    {
        return $this->hasMany(Pelunasan::class, 'id_tagihan', 'id_tagihan');
    }

    public function tagihan()
    {
        return $this->hasOne(Tagihan::class, 'id_pembelian', 'id_pembelian');
    }
}
