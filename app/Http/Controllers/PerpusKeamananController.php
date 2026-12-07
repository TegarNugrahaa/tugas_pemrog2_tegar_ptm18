<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class PerpusKeamananController extends Controller
{
    public function index(Request $request)
    {
        // 1. Whitelist kolom pengurutan agar bebas SQL Injection di orderBy
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'stok'];
        $sortInput      = $request->query('sort', 'kode_buku');
        $sort           = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_buku';

        // 2. Pencarian aman menggunakan Eloquent Parameter Binding (?)
        $keyword = $request->query('q');
        $query   = Buku::query();

        if (!empty($keyword)) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('judul_buku', 'like', '%' . $keyword . '%');
            });
        }

        $bukus   = $query->orderBy($sort, 'asc')->get();
        $catatan = session('catatan_perpus', []);

        return view('perpus_keamanan', [
            'bukus'   => $bukus,
            'keyword' => $keyword,
            'sort'    => $sort,
            'catatan' => $catatan,
        ]);
    }

    public function simpanCatatan(Request $request)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:60',
            'ulasan'   => 'required|string|max:300',
        ]);

        $catatan   = session('catatan_perpus', []);
        $catatan[] = $validated;
        session(['catatan_perpus' => $catatan]);

        return redirect('/perpus/audit-keamanan')
            ->with('sukses', 'Ulasan tersimpan aman dan dinetralkan otomatis oleh Blade Escaping {{ }}!');
    }
}