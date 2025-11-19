<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KritikController extends Controller
{
    // 🔹 Halaman user menampilkan ulasan
    public function ulasanUser()
    {
        $saran = DB::table('saran')->get();
        return view('user.ulasan', compact('saran'));
    }

    // 🔹 Form tambah ulasan (user)
    public function create()
    {
        return view('user.tambahulasan');
    }

    // 🔹 Simpan ulasan dari user (otomatis tersimpan ke admin)
    public function store(Request $request)
    {
        DB::table('saran')->insert([
            'nama'         => $request->nama,
            'kelas'        => $request->kelas,
            'tanggal'      => $request->tanggal,
            'kategori'     => $request->kategori,
            'kritik_saran' => $request->kritik_saran,
        ]);

        // Tidak redirect ke halaman admin — tetap di user
        return redirect()->route('uulasan')->with('success', 'Ulasan berhasil dikirim!');
    }

    // 🔹 Halaman admin melihat semua ulasan
    public function pesanAdmin()
    {
        $saran = DB::table('saran')->get();
        return view('pesan', compact('saran'));
    }

    // 🔹 Hapus data dari admin
    public function destroy($id)
    {
        DB::table('saran')->where('id', $id)->delete();
        return redirect()->route('pesan')->with('success', 'Data berhasil dihapus!');
    }
}
