<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 35px; }
        .box { max-width: 720px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #e67e22; }
        .bg-anggota { background: #27ae60; }
        .grup-pertemuan { margin-top: 16px; padding: 14px; background: #f8f9fa; border-left: 4px solid #2c3e50; border-radius: 6px; }
        .grup-pertemuan h4 { margin: 0 0 10px 0; color: #2c3e50; font-size: 14px; }
        .btn { display: inline-block; padding: 8px 13px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; margin: 3px 6px 3px 0; font-size: 13px; }
        .btn-blue { background: #2980b9; }
        .btn-purple { background: #8e44ad; }
        .btn-green { background: #27ae60; }
        .btn-dark { background: #34495e; }
        .btn-logout { background: #e74c3c; color: white; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 22px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Portal E-Perpustakaan Kampus</h2>
    <p>
        Mahasiswa: <b>{{ Auth::user()->name }}</b> ({{ Auth::user()->email }}) <br>
        Role Aktif:
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge bg-pustakawan">Pustakawan</span>
        @else
            <span class="badge bg-anggota">Anggota</span>
        @endif
    </p>

    <div class="grup-pertemuan">
        <h4>Pertemuan 14 — Autentikasi & Otorisasi Role</h4>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Buku (Khusus Pustakawan)</a>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Pinjam Buku (Khusus Anggota)</a>
    </div>

    <div class="grup-pertemuan">
        <h4>Pertemuan 15 — RESTful API & Web Client</h4>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn btn-blue">Web Client Katalog API</a>
        <a href="{{ url('/api/buku') }}" target="_blank" class="btn btn-blue">Raw JSON (/api/buku)</a>
    </div>

    <div class="grup-pertemuan">
        <h4>Pertemuan 16 — Error Handling & Debugging</h4>
        <a href="{{ url('/perpus/sirkulasi') }}" class="btn btn-purple">Simulasi Try-Catch, dd() & 404</a>
    </div>

    <div class="grup-pertemuan">
        <h4>Pertemuan 17 — Reporting, PDF & Export Excel</h4>
        <a href="{{ url('/perpus/laporan') }}" class="btn btn-green">Laporan Koleksi (PDF / CSV / Print)</a>
    </div>

    <div class="grup-pertemuan">
        <h4>Pertemuan 19 — Audit Keamanan Web (XSS & SQL Injection)</h4>
        <a href="{{ url('/perpus/audit-keamanan') }}" class="btn btn-dark">Lab Pengujian XSS & SQLi</a>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Keluar (Logout)</button>
    </form>
</div>
</body>
</html>