<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\StokLog;

class DashboardController extends Controller
{
  public function index()
{
    $jumlahKategori = Kategori::count();
    $jumlahBarang   = Barang::count();
    $jumlahSuppliers   = Supplier::count();
    $jumlahStokLog   = StokLog::count();

    $kategori = Kategori::withCount('barangs')->get();

    $labels = $kategori->pluck('NamaKategori');
    $data   = $kategori->pluck('barangs_count');

    return view('dashboard', compact(
        'jumlahKategori',
        'jumlahBarang',
        'jumlahSuppliers',
        'jumlahStokLog',
        'labels',
        'data'
    ));
}


}
