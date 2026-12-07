<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Evaluasi Peminjaman Buku</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 560px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #e74c3c; padding: 14px; border-radius: 6px; margin-bottom: 16px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #27ae60; padding: 14px; border-radius: 6px; margin-top: 14px; }
        .btn { display: inline-block; margin-top: 18px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Status Pengajuan Peminjaman Buku</h2>
    @if ($pesan_error)
        <div class="alert-error">
            <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
            {{ $pesan_error }}
        </div>
    @endif
    <p><b>Kode Buku:</b> {{ $buku->kode_buku }}</p>
    <p><b>Judul Buku:</b> {{ $buku->judul_buku }}</p>
    <p><b>Stok Awal:</b> {{ $buku->stok }} eksemplar</p>
    @if (!$pesan_error)
        <div class="alert-sukses">
            Peminjaman <b>{{ $jumlah }} eksemplar</b> disetujui.<br>
            Sisa Stok Tersedia: <b>{{ $sisa_stok }} eksemplar</b>
        </div>
    @endif
    <a href="{{ url('/perpus/sirkulasi') }}" class="btn">&laquo; Kembali</a>
</div>
</body>
</html>