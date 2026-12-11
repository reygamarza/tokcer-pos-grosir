<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailUsulanReorder extends Model
{
    protected $table = 'detail_usulan_reorder';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['id_usulan', 'id_barang', 'jumlah_usulan'];

    public function usulan()
    {
        return $this->belongsTo(UsulanReorder::class, 'id_usulan', 'id_usulan');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
