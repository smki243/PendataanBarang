<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'KategoriID';

    protected $fillable = [
        'NamaKategori',
        'Deskripsi',
    ];

public function barangs()
{
    return $this->hasMany(
        Barang::class,
        'KategoriID',   // foreign key di tabel barangs
        'KategoriID'    // primary key di tabel kategoris
    );
}


}
