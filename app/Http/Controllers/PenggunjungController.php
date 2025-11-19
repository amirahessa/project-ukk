<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\create;


class PenggunjungController extends Controller
{
    public function create(){
        return view('tambah');
    }
    public function pengunjung(){
         $pngnjng = DB::table('tamu')->get();
        //  dd($tambah);
        return view('pengunjung', compact('pngnjng'));
    }
    public function store(Request $request){
         
        DB::table('tamu')->insert([
        'nama_pengunjung'   => $request->nama_pengunjung,
        'kelas'             => $request->kelas,
        'tanggal_kunjungan' => $request->tanggal_kunjungan,
        'keperluan'         => $request->keperluan,

        ]);

        return redirect()->route('pengunjung')->with('success','produk berhasil ditambhkan');
        }

    public function edit($id){
        $keperluan=['Membaca Buku','Mengerjakan Tugas','Meminjam Buku','Mengembalikan Buku','Diskusi','Lainnya'];
        $pengunjung=DB::table('tamu')->where('nama_pengunjung',$id)->first();
        return view ('editpngnjng',compact('pengunjung','keperluan'));
    }
    public function update(Request $request,$id){
        $pengunjung=DB::table('tamu')->where('nama_pengunjung',$id)->first();
        DB::table('tamu')->where('nama_pengunjung',$id)->update([
        'nama_pengunjung'   => $request->nama_pengunjung,
        'kelas'             => $request->kelas,
        'tanggal_kunjungan' => $request->tanggal_kunjungan,
        'keperluan'         => $request->keperluan,



        ]);
        return redirect()->route('pengunjung')->with('success','data berhasil diperbarui');
    }
    public function destroy($id){
        $pengunjung= DB::table('tamu')->where('nama_pengunjung',$id)->first();
        // dd($barang);
        DB::table('tamu')->where('nama_pengunjung',$id)->delete();
        return redirect()->route('pengunjung')->with('success','data berhasil diperbarui');
        
    }

}
