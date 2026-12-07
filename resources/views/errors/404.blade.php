<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Data Tidak Ditemukan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; }
        .card { max-width: 500px; margin: auto; background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #e74c3c; }
        h1 { font-size: 60px; margin: 0; color: #e74c3c; }
        .detail { background: #fdf2f2; color: #9b1c1c; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 12px; padding: 10px 18px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h1>404</h1>
    <h3>Halaman atau Data Buku Tidak Ditemukan</h3>
    <div class="detail">{{ $exception->getMessage() ?: 'URL yang kamu akses tidak tersedia di Portal E-Perpustakaan.' }}</div>
    <a href="{{ url('/perpus/sirkulasi') }}" class="btn">&laquo; Kembali ke Sirkulasi Perpustakaan</a>
</div>
</body>
</html>