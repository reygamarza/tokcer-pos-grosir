<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = [
        'id_penjualan', 'id_pesanan', 'id_pembelian',
        'tanggal', 'nominal', 'metode', 'status_pembayaran', 'referensi_gateway'
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function pesanan()
    {
        return $this->belongsTo(PesananOnline::class, 'id_pesanan', 'id_pesanan');
    }
}
