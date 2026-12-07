<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        :root {
            --bg: #eef3f9;
            --surface: #ffffff;
            --ink: #0f2a47;
            --muted: #5a6f87;
            --line: #d3dde9;
            --soft: #f5f8fc;
            --accent: #1d5fa8;
            --accent-dark: #174a85;
            --blue: #2b78c0;
            --blue-dark: #215f99;
            --purple: #3f5fb0;
            --purple-dark: #324c8f;
            --green: #1a8aa8;
            --green-dark: #146e87;
            --slate: #17375e;
            --slate-dark: #0f2a47;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 32px 16px;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: var(--ink);
            background: var(--bg);
        }

        .box {
            max-width: 760px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 5px solid var(--accent);
            border-radius: 10px;
            padding: 30px 30px 26px;
            box-shadow: 0 12px 32px rgba(15, 42, 71, 0.08);
        }

        h2 {
            margin: 0 0 16px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
        }

        /* Info pengguna */
        .box > p {
            margin: 0 0 8px;
            padding: 14px 16px;
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            line-height: 1.9;
            color: var(--muted);
        }

        .box > p b { color: var(--ink); }

        .badge {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 999px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            vertical-align: middle;
        }

        .bg-pustakawan { background: #17375e; }
        .bg-anggota    { background: var(--blue); }

        /* Grup menu */
        .grup-pertemuan {
            margin-top: 16px;
            padding: 16px 18px 12px;
            background: var(--soft);
            border: 1px solid var(--line);
            border-left: 4px solid var(--accent);
            border-radius: 8px;
        }

        .grup-pertemuan h4 {
            margin: 0 0 12px;
            font-size: 15px;
            font-weight: 600;
            color: var(--ink);
        }

        /* Tombol */
        .btn {
            display: inline-block;
            padding: 9px 15px;
            margin: 0 8px 8px 0;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background .15s;
        }

        .btn:hover { background: var(--accent-dark); }

        .btn-blue   { background: var(--blue); }
        .btn-blue:hover   { background: var(--blue-dark); }
        .btn-purple { background: var(--purple); }
        .btn-purple:hover { background: var(--purple-dark); }
        .btn-green  { background: var(--green); }
        .btn-green:hover  { background: var(--green-dark); }
        .btn-dark   { background: var(--slate); }
        .btn-dark:hover   { background: var(--slate-dark); }

        .btn:focus-visible,
        .btn-logout:focus-visible {
            outline: 3px solid rgba(29, 95, 168, 0.35);
            outline-offset: 2px;
        }

        /* Logout */
        form {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .btn-logout {
            padding: 10px 18px;
            background: #fff;
            color: var(--accent);
            border: 1.5px solid var(--accent);
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .btn-logout:hover { background: var(--accent); color: #fff; }

        @media (max-width: 480px) {
            body { padding: 16px 12px; }
            .box { padding: 22px 18px 20px; }
            h2 { font-size: 22px; }
            .btn { display: block; margin-right: 0; text-align: center; }
            .btn-logout { width: 100%; }
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Portal E-Perpustakaan Kampus Tegar</h2>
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