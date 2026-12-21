<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Barang extends Model
{
    use LogsActivity;

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = [
        'id_kategori', 'kode_sku', 'nama_barang', 'satuan',
        'hpp', 'harga_jual', 'stok_minimum', 'stok_saat_ini', 'status_aktif', 'gambar'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_barang', 'hpp', 'harga_jual', 'stok_minimum', 'status_aktif'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Data barang {$eventName}");
    }

    public static function generateKode(string $namaKategori): string
    {
        // Ambil 3 huruf pertama kategori (huruf besar, tanpa spasi/simbol)
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '',$namaKategori), 0, 3));
        if (strlen($prefix) < 3) {
            $prefix = str_pad($prefix, 3, 'X');
        }

        $terakhir = self::where('kode_sku', 'like',$prefix . '-%')
            ->orderBy('id_barang', 'desc')
            ->first();

        $urut = 1;
        if ($terakhir) {$bagian = explode('-', $terakhir->kode_sku);$urut = isset($bagian[1]) ? ((int)$bagian[1]) + 1 : 1;
        }

        return $prefix . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'id_kategori', 'id_kategori');
    }

    public function kemasan()
    {
        return $this->hasMany(KemasanBarang::class, 'id_barang', 'id_barang');
    }

    public function aturanGrosir()
    {
        return $this->hasMany(AturanHargaGrosir::class, 'id_barang', 'id_barang');
    }

    public function mutasiStok()
    {
        return $this->hasMany(MutasiStok::class, 'id_barang', 'id_barang');
    }

    public function pemasok()
    {
        return $this->belongsToMany(Pemasok::class, 'barang_pemasok', 'id_barang', 'id_pemasok')
                    ->withPivot('harga_beli_terakhir')
                    ->withTimestamps();
    }
}
