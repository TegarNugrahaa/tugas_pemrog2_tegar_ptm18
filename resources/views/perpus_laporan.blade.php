<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Koleksi & Stok Buku Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; color: #2c3e50; }
        .container { max-width: 960px; margin: auto; background: #fff; padding: 26px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; border-bottom: 3px solid #3498db; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; background: #f8f9fa; padding: 14px; border-radius: 8px; border: 1px solid #ddd; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 13px; border-radius: 5px; text-decoration: none; color: #fff; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .summary-box { margin-top: 18px; padding: 14px; background: #ebf5fb; border-left: 5px solid #2980b9; border-radius: 5px; line-height: 1.8; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Inventaris Koleksi Buku Perpustakaan (Status: {{ $status_aktif }})</h2>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/perpus/laporan') }}">
            <label><b>Filter Status Stok:</b></label>
            <select name="status">
                <option value="Semua" {{ $status_aktif === 'Semua' ? 'selected' : '' }}>Semua Buku</option>
                <option value="Tersedia" {{ $status_aktif === 'Tersedia' ? 'selected' : '' }}>Stok Tersedia (&gt; 0)</option>
                <option value="Habis" {{ $status_aktif === 'Habis' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>
        <div>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bukus as $b)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $b->kode_buku }}</b></td>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->stok }} eks</td>
                <td>{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <b>Total Judul Buku:</b> {{ $total_judul }} Judul <br>
        <b>Total Keseluruhan Stok:</b> {{ $total_stok }} Eksemplar
    </div>

    <p class="no-print" style="margin-top: 16px;"><a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a></p>
</div>
</body>
</html>