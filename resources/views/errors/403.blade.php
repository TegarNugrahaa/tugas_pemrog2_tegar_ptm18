<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 - Akses Ditolak</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; }
        .card { max-width: 500px; margin: auto; background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #e67e22; }
        h1 { font-size: 60px; margin: 0; color: #e67e22; }
        .detail { background: #fef5e7; color: #9c640c; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 12px; padding: 10px 18px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h1>403</h1>
    <h3>Akses Ditolak (Otorisasi Role)</h3>
    <div class="detail">{{ $exception->getMessage() ?: 'Kamu tidak memiliki hak akses ke halaman ini.' }}</div>
    <a href="{{ url('/perpus/dashboard') }}" class="btn">&laquo; Kembali ke Dashboard</a>
</div>
</body>
</html>