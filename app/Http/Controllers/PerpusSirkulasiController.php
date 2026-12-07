<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusSirkulasiController extends Controller
{
    public function index()
    {
        // Isi contoh data buku otomatis jika tabel bukus masih kosong
        if (Buku::count() === 0) {
            Buku::create(['kode_buku' => 'BK-001', 'judul_buku' => 'Pemrograman Web Laravel', 'penulis' => 'Septa, S.Kom., M.Kom.', 'stok' => 5]);
            Buku::create(['kode_buku' => 'BK-002', 'judul_buku' => 'Keamanan Aplikasi Web & OWASP', 'penulis' => 'Rizky Pratama', 'stok' => 2]);
            Buku::create(['kode_buku' => 'BK-003', 'judul_buku' => 'Algoritma & Struktur Data (Stok Kosong)', 'penulis' => 'Siti Nabila', 'stok' => 0]);
        }

        return view('perpus_sirkulasi', [
            'bukus' => Buku::orderBy('id', 'asc')->get(),
        ]);
    }

    public function cekPinjam(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            Log::warning("Percobaan akses ID buku tidak terdaftar: {$id}");
            abort(404, "Buku dengan ID {$id} tidak ditemukan di katalog perpustakaan.");
        }

        // Fitur Debugging dd() saat parameter ?debug=1 dikirim
        if ($request->query('debug') === '1') {
            dd([
                'STATUS_DEBUG'  => 'Inspeksi objek Buku sebelum proses validasi stok',
                'id_buku'       => $buku->id,
                'kode_buku'     => $buku->kode_buku,
                'judul_buku'    => $buku->judul_buku,
                'stok_saat_ini' => $buku->stok,
            ]);
        }

        $jumlahPinjam = (int) $request->query('jumlah', 1);

        try {
            if ($buku->stok <= 0) {
                throw new \Exception("Stok buku '{$buku->judul_buku}' sudah habis (0 eksemplar). Tidak dapat dipinjam.");
            }

            if ($jumlahPinjam <= 0 || $jumlahPinjam > $buku->stok) {
                throw new \Exception("Jumlah peminjaman ({$jumlahPinjam}) tidak valid atau melebihi stok tersedia ({$buku->stok}).");
            }

            $sisaStok = $buku->stok - $jumlahPinjam;
            Log::info("Simulasi pinjam berhasil untuk buku {$buku->kode_buku}", ['sisa_stok' => $sisaStok]);

            return view('perpus_sirkulasi_hasil', [
                'buku'        => $buku,
                'jumlah'      => $jumlahPinjam,
                'sisa_stok'   => $sisaStok,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal memproses peminjaman buku ID {$id}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('perpus_sirkulasi_hasil', [
                'buku'        => $buku,
                'jumlah'      => $jumlahPinjam,
                'sisa_stok'   => $buku->stok,
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}