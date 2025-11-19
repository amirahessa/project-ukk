<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserBukuController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kata kunci dari input pencarian
        $search = $request->input('search');

        // Query dasar
        $query = DB::table('data');

        // Jika ada pencarian, tambahkan filter
        if (!empty($search)) {
            $query->where('judul_buku', 'like', "%{$search}%")
                  ->orWhere('pengrang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        }

        // Ambil hasil query
        $daftar = $query->get();

        // Kirim data ke view
        return view('user.buku', compact('daftar', 'search'));
    }
}
