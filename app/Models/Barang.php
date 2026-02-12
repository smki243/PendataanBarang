<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';
    protected $primaryKey = 'BarangID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'KategoriID',
        'NamaBarang',
        'Harga',
        'Stok',
        'Foto',
        'Deskripsi',
    ];

    // relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KategoriID', 'KategoriID');
    }

    // relasi ke stok_logs
    public function stokLogs()
    {
        return $this->hasMany(StokLog::class, 'barang_id', 'BarangID');
    }
}
