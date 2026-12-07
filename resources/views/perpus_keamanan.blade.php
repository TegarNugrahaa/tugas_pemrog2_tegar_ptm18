<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Audit Keamanan Web - E-Perpustakaan</title>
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
            --navy: #17375e;
            --ok-bg: #e3f3ea;
            --ok-ink: #17603a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 28px 16px;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: var(--ink);
            background: var(--bg);
        }

        .banner {
            max-width: 1040px;
            margin: 0 auto 20px;
            background: var(--navy);
            color: #fff;
            padding: 20px 26px;
            border-radius: 10px;
            border-left: 6px solid #5aa0e6;
            box-shadow: 0 8px 24px rgba(15, 42, 71, 0.15);
        }

        .banner h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.3;
        }

        .grid {
            display: flex;
            gap: 20px;
            max-width: 1040px;
            margin: 0 auto;
            flex-wrap: wrap;
            align-items: flex-start;
        }

        .card {
            flex: 1;
            min-width: 320px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 5px solid var(--accent);
            border-radius: 10px;
            padding: 22px 24px 24px;
            box-shadow: 0 12px 32px rgba(15, 42, 71, 0.08);
        }

        .card h3 {
            margin: 0 0 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
            font-size: 17px;
            font-weight: 600;
            line-height: 1.35;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            margin: 6px 0 12px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 6px;
            transition: border-color .15s, box-shadow .15s;
        }

        textarea { resize: vertical; }

        input:hover, select:hover, textarea:hover { border-color: #b3c4d8; }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(29, 95, 168, 0.2);
        }

        button {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
        }

        button:hover { background: var(--accent-dark); }

        button:focus-visible {
            outline: 3px solid rgba(29, 95, 168, 0.35);
            outline-offset: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            font-size: 14px;
        }

        th, td {
            border: 1px solid var(--line);
            padding: 9px 11px;
            text-align: left;
        }

        th {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
            font-weight: 600;
        }

        tbody tr:nth-child(even) { background: var(--soft); }
        tbody tr:hover { background: #e8f0fa; }

        .alert-ok {
            background: var(--ok-bg);
            color: var(--ok-ink);
            border-left: 4px solid var(--ok-ink);
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .ulasan-item {
            background: var(--soft);
            border: 1px solid var(--line);
            border-left: 4px solid var(--accent);
            padding: 11px 14px;
            border-radius: 6px;
            margin-top: 10px;
            overflow-wrap: anywhere;
        }

        .ulasan-item b { color: var(--navy); }

        .back-link {
            max-width: 1040px;
            margin: 20px auto 0;
        }

        .back-link a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .back-link a:hover { text-decoration: underline; }

        @media (max-width: 520px) {
            body { padding: 16px 12px; }
            .banner { padding: 16px 18px; }
            .banner h2 { font-size: 19px; }
            .card { min-width: 0; padding: 18px 16px 20px; }
        }
    </style>
</head>
<body>
<div class="banner">
    <h2>Audit &amp; Pengujian Keamanan Web (Anti-XSS &amp; Anti-SQL Injection)</h2>
</div>

<div class="grid">
    <!-- Panel 1: Anti-SQL Injection -->
    <div class="card">
        <h3>1. Pencarian Katalog (Eloquent Binding + Whitelist)</h3>
        <form method="GET" action="{{ url('/perpus/audit-keamanan') }}">
            <input type="text" name="q" value="{{ $keyword }}" placeholder="Coba payload: ' OR '1'='1">
            <select name="sort">
                <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode Buku</option>
                <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul Buku</option>
                <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Urutkan: Stok</option>
            </select>
            <button type="submit">Cari Buku</button>
        </form>

        <table>
            <thead>
                <tr><th>Kode</th><th>Judul Buku</th><th>Stok</th></tr>
            </thead>
            <tbody>
                @forelse ($bukus as $b)
                    <tr>
                        <td>{{ $b->kode_buku }}</td>
                        <td>{{ $b->judul_buku }}</td>
                        <td>{{ $b->stok }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Data tidak ditemukan (Payload SQLi berhasil ditangkal).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Panel 2: Anti-XSS -->
    <div class="card">
        <h3>2. Ulasan Buku (Blade Auto-Escaping &#123;&#123; &#125;&#125; &amp; @csrf)</h3>
        @if (session('sukses'))
            <div class="alert-ok">{{ session('sukses') }}</div>
        @endif

        <form method="POST" action="{{ url('/perpus/audit-keamanan/ulasan') }}">
            @csrf
            <input type="text" name="pengirim" placeholder="Nama Mahasiswa" required>
            <textarea name="ulasan" rows="3" placeholder="Coba payload: <script>alert('XSS')</script>" required></textarea>
            <button type="submit">Kirim Ulasan</button>
        </form>

        @foreach ($catatan as $c)
            <div class="ulasan-item">
                <b>{{ $c['pengirim'] }}</b><br>
                {{ $c['ulasan'] }}
            </div>
        @endforeach
    </div>
</div>

<p class="back-link"><a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a></p>
</body>
</html>