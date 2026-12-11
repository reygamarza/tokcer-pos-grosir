<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananOnline extends Model
{
    protected $table = 'pesanan_online';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = ['id_pelanggan', 'no_pesanan', 'tanggal', 'total', 'status_pesanan', 'catatan'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}
