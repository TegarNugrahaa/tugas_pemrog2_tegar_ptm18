<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku RESTful API</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 35px; }
        .card { max-width: 860px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        .badge-ok { background: #27ae60; color: #fff; padding: 5px 12px; border-radius: 99px; font-size: 12px; font-weight: bold; }
        .alert { display: none; padding: 10px 14px; border-radius: 6px; font-size: 13px; margin-top: 14px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .form-row input { flex: 1; min-width: 140px; padding: 9px; border: 1px solid #ccc; border-radius: 6px; }
        .btn-simpan { background: #3498db; color: #fff; border: none; padding: 9px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: #fff; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: #fff; border: none; padding: 6px 12px; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; }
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

    <p style="margin-top: 18px;">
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