<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['id_pengguna', 'nama', 'kontak', 'alamat', 'status_kredit', 'batas_kredit'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan', 'id_pelanggan');
    }

    // Helper untuk mengecek total piutang pelanggan yang belum lunas (FR-11)
    public function totalPiutangAktif(): float
    {
        return Tagihan::where('jenis_tagihan', 'piutang')
            ->where('status', '!=', 'lunas')
            ->whereHas('penjualan', fn($q) => $q->where('id_pelanggan', $this->id_pelanggan))
            ->sum('sisa_tagihan');
    }
}
