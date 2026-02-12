<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\BarangCreatedMail;
use App\Exports\BarangExport; 
use Maatwebsite\Excel\Facades\Excel; 
use Barryvdh\DomPDF\Facade\Pdf; 

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');
        
        // SEARCH
        if ($request->has('search') && !empty($request->search)) {
            $query->where('NamaBarang', 'like', '%' . $request->search . '%');
        }
        
        // FILTER KATEGORI
        if ($request->has('kategori_id') && !empty($request->kategori_id)) {
            $query->where('KategoriID', $request->kategori_id);
        }
        
        // FILTER STOK
        if ($request->has('stok_min') && !empty($request->stok_min)) {
            $query->where('Stok', '>=', $request->stok_min);
        }
        
        if ($request->has('stok_max') && !empty($request->stok_max)) {
            $query->where('Stok', '<=', $request->stok_max);
        }
        
        // SORTING
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('NamaBarang', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('NamaBarang', 'desc');
                break;
            case 'stok_asc':
                $query->orderBy('Stok', 'asc');
                break;
            case 'stok_desc':
                $query->orderBy('Stok', 'desc');
                break;
            case 'harga_asc':
                $query->orderBy('Harga', 'asc');
                break;
            case 'harga_desc':
                $query->orderBy('Harga', 'desc');
                break;
            default:
                $query->latest();
        }
        
        $barangs = $query->paginate(10);
        $kategoris = Kategori::all();
        
        return view('barangs.index', compact('barangs', 'kategoris'));
    }

    public function exportExcel()
    {
        return Excel::download(new BarangExport, 'data-barang-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $barangs = Barang::with('kategori')->latest()->get();
        
        $pdf = Pdf::loadView('barangs.export-pdf', [
            'barangs' => $barangs,
            'tanggal' => date('d/m/Y H:i:s')
        ]);
        
        return $pdf->download('data-barang-' . date('Y-m-d') . '.pdf');
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barangs.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'KategoriID' => 'required',
            'NamaBarang' => 'required|string|max:255',
            'Harga'      => 'required|integer',
            'Stok'       => 'required|integer',
            'Foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Deskripsi'  => 'required'
        ]);

        $data = $request->all();

        if ($request->hasFile('Foto')) {
            $data['Foto'] = $request->file('Foto')->store('barang', 'public');
        }

        $barang = Barang::create($data);

        StokLog::create([
            'barang_id' => $barang->BarangID,
            'user_id'   => auth()->id(),
            'jumlah'    => $request->Stok,
            'tipe'      => 'masuk',
        ]);

        Mail::to('dummy@mail.com')->send(new BarangCreatedMail($barang));

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoris = Kategori::all();
        return view('barangs.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'KategoriID' => 'required',
            'NamaBarang' => 'required|string|max:255',
            'Harga'      => 'required|integer',
            'Stok'       => 'required|integer',
            'Foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Deskripsi'  => 'required'
        ]);

        $stokLama = $barang->Stok;
        $stokBaru = $request->Stok;

        $data = $request->all();

        if ($request->hasFile('Foto')) {
            if ($barang->Foto) {
                Storage::disk('public')->delete($barang->Foto);
            }
            $data['Foto'] = $request->file('Foto')->store('barang', 'public');
        }

        $barang->update($data);

        if ($stokBaru != $stokLama) {
            StokLog::create([
                'barang_id' => $barang->BarangID,
                'user_id'   => auth()->id(),
                'jumlah'    => abs($stokBaru - $stokLama),
                'tipe'      => $stokBaru > $stokLama ? 'masuk' : 'keluar',
            ]);
        }

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->Foto) {
            Storage::disk('public')->delete($barang->Foto);
        }

        $barang->delete();

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil dihapus');
    }
}