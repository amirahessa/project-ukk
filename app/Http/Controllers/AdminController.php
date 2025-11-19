<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Hitung total buku dari tabel 'data'
        $totalBuku = DB::table('data')->count();

        // Hitung total pengunjung dari tabel 'pengunjung'
        $totalPengunjung = DB::table('tamu')->count();

        // Hitung total buku yang dipinjam dari tabel 'koleksi_khusus' atau 'peminjaman'
        $bukuDipinjam = DB::table('koleksi')->where('kondisi', 'dipinjam')->count();

        // Kirim data ke view
        return view('dashboard', compact('totalBuku', 'totalPengunjung', 'bukuDipinjam'));
    }
}
