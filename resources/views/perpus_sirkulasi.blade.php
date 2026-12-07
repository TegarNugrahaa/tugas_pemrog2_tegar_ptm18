<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi Error Handling & Debugging Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 860px; margin: auto; background: #fff; padding: 26px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 11px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .btn { padding: 6px 12px; background: #27ae60; color: #fff; text-decoration: none; border-radius: 5px; font-size: 13px; margin-right: 4px; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
<div class="container">
    <h2>Simulasi Error Handling & Debugging Sirkulasi Buku</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul Buku</th>
                <th>Stok</th>
                <th>Aksi Pengujian</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bukus as $b)
            <tr>
                <td><b>{{ $b->kode_buku }}</b></td>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->stok }} eks</td>
                <td>
                    <a href="{{ url('/perpus/sirkulasi/pinjam/' . $b->id . '?jumlah=1') }}" class="btn">Uji Pinjam (1)</a>
                    <a href="{{ url('/perpus/sirkulasi/pinjam/' . $b->id . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top: 18px;">
        <b>Uji Error 404:</b> <a href="{{ url('/perpus/sirkulasi/pinjam/99999') }}">Klik untuk akses ID buku tidak terdaftar (99999)</a> |
        <a href="{{ url('/perpus/dashboard') }}">Kembali ke Dashboard</a>
    </p>
</div>
</body>
</html>