<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokLog extends Model
{
    use HasFactory;

    protected $table = 'stok_logs';

    protected $fillable = [
        'barang_id',
        'user_id',
        'jumlah',
        'tipe',
    ];

    // relasi ke barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'BarangID');
    }

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
