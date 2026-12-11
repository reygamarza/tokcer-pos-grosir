<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retur extends Model
{
    protected $table = 'retur';
    protected $primaryKey = 'id_retur';
    protected $fillable = ['id_pengguna', 'tanggal', 'jenis_retur', 'id_referensi_transaksi', 'alasan'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }

    public function detail()
    {
        return $this->hasMany(DetailRetur::class, 'id_retur', 'id_retur');
    }
}
