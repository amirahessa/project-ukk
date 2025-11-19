<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TabelData;
use App\Http\Controllers\create;

class KoleksiController extends Controller
{   
     public function create(){
        return view('tambahkoleksi');
    }
    public function khusus(){
         $koleksi = DB::table('koleksi')->get();
      
        return view('khusus', compact('koleksi'));
    }
    public function store(Request $request){
         
        DB::table('koleksi')->insert([
        'kode_koleksi'   => $request->kode_koleksi,
        'judul_koleksi'  => $request->judul_koleksi,
        'jenis_koleksi'  => $request->jenis_koleksi,
        'pengarang'      => $request->pengarang,
        'kondisi'        => $request->kondisi,


        ]);

        return redirect()->route('khusus')->with('success','data buku berhasil ditambahkan');
        }

    public function edit($id){
        $kondisi=['rusak','dipinjam','tersedia'];
        $jenis=['Buku Langka','Naskah Kuno','Foto Lama','Karya Ilmiah','Koleksi Digital','Dokumen Lokal'];
        $khusus=DB::table('koleksi')->where('kode_koleksi',$id)->first();
        return view ('editkoleksi',compact('khusus','kondisi','jenis'));
    }
    public function update(Request $request,$id){
        $khusus=DB::table('koleksi')->where('kode_koleksi',$id)->first();
        DB::table('koleksi')->where('kode_koleksi',$id)->update([
        'kode_koleksi'   => $request->kode_koleksi,
        'judul_koleksi'  => $request->judul_koleksi,
        'jenis_koleksi'  => $request->jenis_koleksi,
        'pengarang'      => $request->pengarang,
        'kondisi'        => $request->kondisi,



        ]);
        return redirect()->route('khusus')->with('success','data buku berhasil diperbarui');
    }
    public function destroy($id){
        $khusus= DB::table('koleksi')->where('kode_koleksi',$id)->first();
        // dd($barang);
        DB::table('koleksi')->where('kode_koleksi',$id)->delete();
        return redirect()->route('khusus')->with('success','data buku berhasil diperbarui');
        
    }

}

