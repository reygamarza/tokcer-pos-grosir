<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsulanReorder extends Model
{
    protected $table = 'usulan_reorder';
    protected $primaryKey = 'id_usulan';
    protected $fillable = ['id_pemasok', 'id_penyetuju', 'tanggal', 'status'];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok', 'id_pemasok');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'id_penyetuju', 'id');
    }

    public function detail()
    {
        return $this->hasMany(DetailUsulanReorder::class, 'id_usulan', 'id_usulan');
    }
}
