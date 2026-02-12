<?php

namespace App\Http\Controllers;

use App\Models\StokLog;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokLogController extends Controller
{
    public function index(Request $request)
    {
        $query = StokLog::with(['barang', 'user']);
        
        // SEARCH
        if ($request->has('search') && !empty($request->search)) {
            $query->whereHas('barang', function($q) use ($request) {
                $q->where('NamaBarang', 'like', '%' . $request->search . '%');
            });
        }
        
        // FILTER TIPE
        if ($request->has('tipe') && !empty($request->tipe)) {
            $query->where('tipe', $request->tipe);
        }
        
        // FILTER TANGGAL
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // SORTING
        $sort = $request->get('sort', 'latest');
        if ($sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }
        
        $stokLogs = $query->paginate(10);
        $barangs = Barang::all();
        
        return view('stok_logs.index', compact('stokLogs', 'barangs'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('stok_logs.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,BarangID',
            'jumlah'    => 'required|integer|min:1',
            'tipe'      => 'required|in:masuk,keluar',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::where('BarangID', $request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            StokLog::create([
                'barang_id' => $barang->BarangID,
                'user_id'   => Auth::id(),
                'jumlah'    => $request->jumlah,
                'tipe'      => $request->tipe,
            ]);

            if ($request->tipe === 'masuk') {
                $barang->Stok += $request->jumlah;
            } else {
                $barang->Stok -= $request->jumlah;
            }

            $barang->save();
        });

        return redirect()
            ->route('stok_logs.index')
            ->with('success', 'Stok berhasil ditambahkan');
    }

    public function edit($id)
    {
        $stokLog = StokLog::findOrFail($id);
        $barangs = Barang::all();
        return view('stok_logs.edit', compact('stokLog', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,BarangID',
            'jumlah'    => 'required|integer|min:1',
            'tipe'      => 'required|in:masuk,keluar',
        ]);

        DB::transaction(function () use ($request, $id) {
            $stokLog = StokLog::findOrFail($id);

            // rollback stok lama
            $barangLama = Barang::where('BarangID', $stokLog->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($stokLog->tipe === 'masuk') {
                $barangLama->Stok -= $stokLog->jumlah;
            } else {
                $barangLama->Stok += $stokLog->jumlah;
            }

            $barangLama->save();

            // update log
            $stokLog->update([
                'barang_id' => $request->barang_id,
                'jumlah'    => $request->jumlah,
                'tipe'      => $request->tipe,
            ]);

            // apply stok baru
            $barangBaru = Barang::where('BarangID', $request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->tipe === 'masuk') {
                $barangBaru->Stok += $request->jumlah;
            } else {
                $barangBaru->Stok -= $request->jumlah;
            }

            $barangBaru->save();
        });

        return redirect()
            ->route('stok_logs.index')
            ->with('success', 'Stok berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $stokLog = StokLog::findOrFail($id);

            $barang = Barang::where('BarangID', $stokLog->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($stokLog->tipe === 'masuk') {
                $barang->Stok -= $stokLog->jumlah;
            } else {
                $barang->Stok += $stokLog->jumlah;
            }

            $barang->save();
            $stokLog->delete();
        });

        return back()->with('success', 'Stok log berhasil dihapus');
    }
}