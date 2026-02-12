<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Barang::with('kategori')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Stok',
            'Satuan',
            'Harga Beli',
            'Harga Jual',
            'Deskripsi'
        ];
    }

    public function map($barang): array
    {
        static $i = 1;
        return [
            $i++,
            $barang->KodeBarang,
            $barang->NamaBarang,
            $barang->kategori->NamaKategori ?? '-',
            $barang->Stok,
            $barang->Satuan,
            'Rp ' . number_format($barang->HargaBeli, 0, ',', '.'),
            'Rp ' . number_format($barang->HargaJual, 0, ',', '.'),
            $barang->Deskripsi
        ];
    }
}