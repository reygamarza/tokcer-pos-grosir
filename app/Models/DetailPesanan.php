<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['id_pesanan', 'id_kemasan', 'qty', 'harga_satuan', 'subtotal'];

    public function pesanan()
    {
        return $this->belongsTo(PesananOnline::class, 'id_pesanan', 'id_pesanan');
    }

    public function kemasan()
    {
        return $this->belongsTo(KemasanBarang::class, 'id_kemasan', 'id_kemasan');
    }
}
