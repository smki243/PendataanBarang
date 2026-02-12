<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Barang PDF</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 12px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #333; 
            padding-bottom: 10px; 
        }
        .header h1 { 
            margin: 0; 
            font-size: 20px;
            color: #333;
        }
        .header p { 
            margin: 5px 0; 
            color: #666;
            font-size: 14px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th { 
            background-color: #f2f2f2; 
            text-align: left; 
            padding: 8px; 
            border: 1px solid #ddd;
            font-weight: bold;
        }
        td { 
            padding: 8px; 
            border: 1px solid #ddd; 
        }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 11px; 
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA BARANG</h1>
        <p>Inventory Management System</p>
        <p>Tanggal Cetak: {{ $tanggal }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Barang</th>
                <th class="text-right">Harga</th>
                <th class="text-center">Stok</th>
                <th class="text-right">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalStok = 0;
                $totalNilai = 0;
            @endphp
            
            @foreach($barangs as $index => $barang)
            @php
                $nilai = $barang->Harga * $barang->Stok;
                $totalStok += $barang->Stok;
                $totalNilai += $nilai;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $barang->NamaBarang }}</td>
                <td class="text-right">Rp {{ number_format($barang->Harga, 0, ',', '.') }}</td>
                <td class="text-center">{{ $barang->Stok }}</td>
                <td class="text-right">Rp {{ number_format($nilai, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            
            <tr class="total-row">
                <td colspan="3" class="text-center"><strong>TOTAL</strong></td>
                <td class="text-center"><strong>{{ $totalStok }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Total Data: {{ $barangs->count() }} barang | Total Stok: {{ $totalStok }} | Total Nilai: Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
        <p>Dicetak oleh: {{ auth()->user()->name ?? 'System' }} | {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>