# Portal E-Perpustakaan Kampus (Laravel)

Aplikasi web manajemen perpustakaan kampus berbasis Laravel yang dikembangkan untuk memenuhi tugas praktikum mata kuliah **Pemrograman Web 2** (Pertemuan 14 – 19).

## Identitas Mahasiswa
* **Nama:** Muhammad Tegar Nugraha
* **NIM:** 231011402768
* **Kelas:** 07TPLP017
* **Program Studi:** Teknik Informatika – Universitas Pamulang

## Daftar Fitur per Pertemuan

1. **Pertemuan 14 — Autentikasi & Otorisasi Role (`/perpus/login`, `/perpus/register`, `/perpus/dashboard`)**
   * Registrasi dan login pengguna dengan hashing password (`Hash::make`).
   * Pembatasan hak akses berbasis middleware kustom `CekRole` untuk role `pustakawan` dan `anggota`.

2. **Pertemuan 15 — RESTful API & Web Client (`/api/buku`, `/perpus/katalog-api`)**
   * Endpoint JSON CRUD (`GET`, `POST`, `PUT`, `DELETE`) untuk resource katalog buku.
   * Antarmuka web client berbasis JavaScript `Fetch API`.

3. **Pertemuan 16 — Error Handling, Debugging & Testing (`/perpus/sirkulasi`)**
   * Penanganan exception stok buku menggunakan `try-catch` dan pencatatan log (`Log::error`).
   * Halaman error kustom `404` dan `403`, inspeksi variabel dengan `dd()`, serta automated testing menggunakan `php artisan test`.

4. **Pertemuan 17 — Reporting, Export PDF & Excel (`/perpus/laporan`)**
   * Filter laporan koleksi berdasarkan status stok (`Semua`, `Tersedia`, `Habis`).
   * Preview dan download PDF resmi menggunakan `barryvdh/laravel-dompdf`, export CSV kompatibel Microsoft Excel, serta mode cetak langsung (`@media print`).

5. **Pertemuan 18 — Version Control & Kolaborasi GitHub**
   * Pengelolaan kode sumber menggunakan Git, alur *branching* dan *merging*, serta publikasi repositori ke GitHub.

6. **Pertemuan 19 — Audit & Mitigasi Keamanan Web (`/perpus/audit-keamanan`)**
   * Mitigasi Cross-Site Scripting (XSS) menggunakan Blade auto-escaping (`{{ }}`) dan proteksi form `@csrf`.
   * Mitigasi SQL Injection menggunakan Eloquent ORM Parameter Binding serta *whitelist* kolom pengurutan.

## Cara Menjalankan Proyek di Lokal

1. Clone repositori ini:

   ```bash
   git clone https://github.com/TegarNugrahaa/tugas_pemrog2_tegar_ptm18.git
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd tugas_pemrog2_tegar_ptm18
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

7. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

8. Buka aplikasi melalui browser:

   ```text
   http://127.0.0.1:8000
   ```

## Teknologi yang Digunakan

* **Framework:** Laravel
* **Bahasa Pemrograman:** PHP
* **Database:** MySQL
* **Frontend:** HTML, CSS, JavaScript, Blade
* **Version Control:** Git dan GitHub

---

**Teknik Informatika – Universitas Pamulang**