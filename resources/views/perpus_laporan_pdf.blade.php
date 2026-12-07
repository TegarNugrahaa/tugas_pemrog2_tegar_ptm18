<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Laporan Katalog Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 3px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; }
        .data-table th { background: #2c3e50; color: #fff; text-align: center; }
        .text-center { text-align: center; }
        .total-row { background: #f2f4f4; font-weight: bold; }
        .ttd { width: 100%; margin-top: 40px; }
        .ttd td { text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>UPT Perpustakaan Universitas Pamulang</h2>
        <h4>Laporan Rekapitulasi Inventaris Koleksi & Stok Buku</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: perpus@unpam.ac.id</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:20%;"><b>Filter Status</b></td>
            <td style="width:30%;">: {{ $status_aktif }}</td>
            <td style="width:20%;"><b>Tanggal Cetak</b></td>
            <td style="width:30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Petugas Cetak</b></td>
            <td>: Muhammad Rafly Farella</td>
            <td><b>NIM / Kelas</b></td>
            <td>: 231011400901 / 06TPLP017</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:6%;">No</th>
                <th style="width:15%;">Kode</th>
                <th style="width:37%;">Judul Buku</th>
                <th style="width:22%;">Penulis</th>
                <th style="width:10%;">Stok</th>
                <th style="width:10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bukus as $b)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $b->kode_buku }}</td>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->penulis }}</td>
                <td class="text-center">{{ $b->stok }}</td>
                <td class="text-center">{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL JUDUL BUKU</td>
                <td colspan="2" class="text-center">{{ $total_judul }} Judul</td>
            </tr>
            <tr class="total-row" style="background:#d6eaf8;">
                <td colspan="4" style="text-align:right;">TOTAL KESELURUHAN STOK</td>
                <td colspan="2" class="text-center">{{ $total_stok }} Eksemplar</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br><b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ................................. )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br><b>Pustakawan Pengelola</b>
                <div class="ruang-ttd"></div>
                <u><b>( Muhammad Rafly Farella )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>