<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    protected $table = 'stok_opname';
    protected $primaryKey = 'id_opname';
    protected $fillable = ['id_pengguna', 'tanggal', 'catatan'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }

    public function detail()
    {
        return $this->hasMany(DetailStokOpname::class, 'id_opname', 'id_opname');
    }
}
