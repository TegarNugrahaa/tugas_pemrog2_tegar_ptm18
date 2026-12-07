<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PerpusMandiriTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_sirkulasi_utama_dapat_diakses(): void
    {
        $response = $this->get('/perpus/sirkulasi');

        $response->assertStatus(200);
       $response->assertSee('Simulasi Error Handling & Debugging Sirkulasi Buku', false);
    }

    public function test_error_handling_saat_stok_buku_habis(): void
    {
        $bukuHabis = Buku::create([
            'kode_buku'  => 'BK-TEST-0',
            'judul_buku' => 'Buku Uji Stok Kosong',
            'penulis'    => 'Tester',
            'stok'       => 0,
        ]);

        $response = $this->get('/perpus/sirkulasi/pinjam/' . $bukuHabis->id . '?jumlah=1');

        $response->assertStatus(200);
        $response->assertSee('Stok buku');
    }

    public function test_id_buku_tidak_terdaftar_menampilkan_404(): void
    {
        $response = $this->get('/perpus/sirkulasi/pinjam/999999');

        $response->assertStatus(404);
    }
}