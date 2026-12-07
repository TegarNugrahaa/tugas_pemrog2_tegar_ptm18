<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku RESTful API</title>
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
            --err-bg: #fbe9e7;
            --err-ink: #a3261b;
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

        .card {
            max-width: 900px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 5px solid var(--accent);
            border-radius: 10px;
            padding: 28px 30px 26px;
            box-shadow: 0 12px 32px rgba(15, 42, 71, 0.08);
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--line);
            padding-bottom: 14px;
        }

        h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.25;
        }

        .badge-ok {
            background: var(--accent);
            color: #fff;
            padding: 5px 13px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .alert {
            display: none;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 16px;
        }

        .alert-sukses { background: var(--ok-bg); color: var(--ok-ink); border-left: 4px solid var(--ok-ink); }
        .alert-error  { background: var(--err-bg); color: var(--err-ink); border-left: 4px solid var(--err-ink); }

        .form-row {
            display: flex;
            gap: 10px;
            margin-top: 18px;
            padding: 14px;
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            flex-wrap: wrap;
        }

        .form-row input {
            flex: 1;
            min-width: 140px;
            padding: 10px 12px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 6px;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-row input:hover { border-color: #b3c4d8; }

        .form-row input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(29, 95, 168, 0.2);
        }

        .btn-simpan {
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

        .btn-simpan:hover { background: var(--accent-dark); }

        .btn-simpan:focus-visible,
        .btn-hapus:focus-visible {
            outline: 3px solid rgba(29, 95, 168, 0.35);
            outline-offset: 2px;
        }

        .table-wrap {
            margin-top: 20px;
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background: var(--navy);
            color: #fff;
            text-align: left;
            padding: 11px 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--line);
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:nth-child(even) { background: var(--soft); }
        tbody tr:hover { background: #e8f0fa; }

        .btn-hapus {
            background: #fff;
            color: var(--accent);
            border: 1.5px solid var(--accent);
            padding: 5px 12px;
            border-radius: 6px;
            font: inherit;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .btn-hapus:hover { background: var(--accent); color: #fff; }

        .footer-links {
            margin: 20px 0 0;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 14px;
        }

        .footer-links a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .footer-links a:hover { text-decoration: underline; }

        @media (max-width: 520px) {
            body { padding: 16px 12px; }
            .card { padding: 22px 18px 20px; }
            h2 { font-size: 20px; }
            .btn-simpan { width: 100%; }
        }
    </style>
</head>
<body>
<div class="card">
    <div class="header-row">
        <h2>Katalog Buku E-Perpustakaan (RESTful API Client)</h2>
        <span class="badge-ok">ENDPOINT: /api/buku</span>
    </div>

    <div id="kotakPesan" class="alert"></div>

    <form id="formApiBuku" class="form-row">
        <input type="text" id="kode_buku" placeholder="Kode (Misal: BK-001)" required>
        <input type="text" id="judul_buku" placeholder="Judul Buku" required>
        <input type="text" id="penulis" placeholder="Nama Penulis" required>
        <input type="number" id="stok" min="0" placeholder="Stok" required>
        <button type="submit" class="btn-simpan">+ Simpan via API</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyBuku">
                <tr><td colspan="5">Memuat data dari /api/buku...</td></tr>
            </tbody>
        </table>
    </div>

    <p class="footer-links">
        <a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a> |
        <a href="{{ url('/api/buku') }}" target="_blank">Lihat Raw JSON (/api/buku)</a>
    </p>
</div>

<script>
const API_URL = '/api/buku';

function tampilkanPesan(teks, sukses = true) {
    const box = document.getElementById('kotakPesan');
    box.style.display = 'block';
    box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
    box.innerText = teks;
}

async function muatDataBuku() {
    const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    const tbody = document.getElementById('tabelBodyBuku');
    tbody.innerHTML = '';

    if (json.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">Belum ada data buku. Silakan tambah melalui form di atas.</td></tr>';
        return;
    }

    json.data.forEach(b => {
        tbody.innerHTML += `
            <tr>
                <td><b>${b.kode_buku}</b></td>
                <td>${b.judul_buku}</td>
                <td>${b.penulis}</td>
                <td>${b.stok} eks</td>
                <td><button class="btn-hapus" onclick="hapusBuku(${b.id})">Hapus (DELETE)</button></td>
            </tr>
        `;
    });
}

document.getElementById('formApiBuku').addEventListener('submit', async function(e) {
    e.preventDefault();
    const payload = {
        kode_buku: document.getElementById('kode_buku').value,
        judul_buku: document.getElementById('judul_buku').value,
        penulis: document.getElementById('penulis').value,
        stok: parseInt(document.getElementById('stok').value)
    };

    const res = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (res.status === 201) {
        tampilkanPesan(json.pesan, true);
        this.reset();
        muatDataBuku();
    } else {
        tampilkanPesan(json.pesan, false);
    }
});

async function hapusBuku(id) {
    const res = await fetch(`${API_URL}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    const json = await res.json();
    tampilkanPesan(json.pesan, res.ok);
    muatDataBuku();
}

muatDataBuku();
</script>
</body>
</html>