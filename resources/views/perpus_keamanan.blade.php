<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Audit Keamanan Web - E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 25px; color: #2c3e50; }
        .banner { max-width: 1040px; margin: 0 auto 20px; background: #2c3e50; color: #fff; padding: 16px 22px; border-radius: 8px; }
        .grid { display: flex; gap: 20px; max-width: 1040px; margin: auto; flex-wrap: wrap; }
        .card { flex: 1; min-width: 320px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        input, select, textarea { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #3498db; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .alert-ok { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 13px; }
        .ulasan-item { background: #f8f9fa; border: 1px solid #ddd; padding: 10px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>
<div class="banner">
    <h2 style="margin:0;">Audit &amp; Pengujian Keamanan Web (Anti-XSS &amp; Anti-SQL Injection)</h2>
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

<p style="max-width:1040px; margin:18px auto 0;"><a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a></p>
</body>
</html>