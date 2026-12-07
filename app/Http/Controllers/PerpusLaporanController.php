<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PerpusLaporanController extends Controller
{
    private function ambilDataBuku(string $status = 'Semua')
    {
        if (Buku::count() === 0) {
            Buku::create(['kode_buku' => 'BK-001', 'judul_buku' => 'Pemrograman Web Laravel', 'penulis' => 'Septa, S.Kom., M.Kom.', 'stok' => 5]);
            Buku::create(['kode_buku' => 'BK-002', 'judul_buku' => 'Keamanan Aplikasi Web & OWASP', 'penulis' => 'Rizky Pratama', 'stok' => 2]);
            Buku::create(['kode_buku' => 'BK-003', 'judul_buku' => 'Algoritma & Struktur Data', 'penulis' => 'Siti Nabila', 'stok' => 0]);
        }

        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Habis') {
            $query->where('stok', '=', 0);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $bukus  = $this->ambilDataBuku($status);

        return view('perpus_laporan', [
            'bukus'        => $bukus,
            'status_aktif' => $status,
            'total_judul'  => $bukus->count(),
            'total_stok'   => $bukus->sum('stok'),
        ]);
    }

    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode   = $request->query('mode', 'download');
        $bukus  = $this->ambilDataBuku($status);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus'         => $bukus,
            'status_aktif'  => $status,
            'total_judul'   => $bukus->count(),
            'total_stok'    => $bukus->sum('stok'),
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        return $mode === 'stream' ? $pdf->stream($namaFile) : $pdf->download($namaFile);
    }

    public function exportExcel(Request $request)
    {
        $status   = $request->query('status', 'Semua');
        $bukus    = $this->ambilDataBuku($status);
        $namaFile = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$namaFile\"",
        ];

        return response()->streamDownload(function () use ($bukus) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Microsoft Excel membaca pemisah kolom dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok (Eksemplar)', 'Status'], ';');

            $no = 1;
            foreach ($bukus as $b) {
                fputcsv($handle, [
                    $no++,
                    $b->kode_buku,
                    $b->judul_buku,
                    $b->penulis,
                    $b->stok,
                    $b->stok > 0 ? 'Tersedia' : 'Habis',
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL JUDUL BUKU', $bukus->count(), ''], ';');
            fputcsv($handle, ['', '', '', 'TOTAL EKSEMPLAR STOK', $bukus->sum('stok'), ''], ';');

            fclose($handle);
        }, $namaFile, $headers);
    }
}