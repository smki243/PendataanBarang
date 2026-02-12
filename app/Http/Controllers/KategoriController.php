<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('barangs');
        
        // SEARCH
        if ($request->has('search') && !empty($request->search)) {
            $query->where('NamaKategori', 'like', '%' . $request->search . '%');
        }
        
        // SORTING
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('NamaKategori', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('NamaKategori', 'desc');
                break;
            default:
                $query->latest();
        }
        
        $kategoris = $query->paginate(10);
        
        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaKategori' => 'required',
            'Deskripsi' => 'required',
        ]);
        
        Kategori::create([
            'NamaKategori' => $request->NamaKategori,
            'Deskripsi' => $request->Deskripsi,
        ]);
        
        return redirect('/kategoris')
                ->with('success', 'Data kategori berhasil disimpan');
    }

    public function edit($kategori)
    {
        $kategori = Kategori::findOrFail($kategori);
        return view('kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, $kategori)
    {
        $request->validate([
            'NamaKategori' => 'required',
            'Deskripsi'    => 'required',
        ]);

        $data = Kategori::findOrFail($kategori);
        $data->update([
            'NamaKategori' => $request->NamaKategori,
            'Deskripsi'    => $request->Deskripsi,
        ]);

        return redirect('/kategoris')
                ->with('success', 'Data kategori berhasil diperbarui');
    }

    public function destroy($kategori)
    {
        $data = Kategori::findOrFail($kategori);
        $data->delete();

        return redirect('/kategoris')
                ->with('success', 'Data kategori berhasil dihapus');
    }
}