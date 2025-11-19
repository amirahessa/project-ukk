<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TabelData;
use App\Http\Controllers\create;

class BukuController extends Controller
{
     public function create(){
        return view('insert');
    }
    public function buku(){
         $tambah = DB::table('data')->get();
        //  dd($tambah);
        return view('buku', compact('tambah'));
    }
   
    public function store(Request $request){
         
        DB::table('data')->insert([
         'kode_buku'=> $request->kode_buku,
         'judul_buku'=> $request->judul_buku,
         'pengrang'=> $request->pengrang,
         'penerbit'=> $request->penerbit,
         'tahun_penerbit'=> $request->tahun_penerbit,
         'kategori'=> $request->kategori,

        ]);

        return redirect()->route('buku')->with('success','data buku berhasil ditambahkan');
        }

    public function edit($id){
        $keterangan=['Novel','Pendidikan','Agama','Anak-anak','Bahasa','Kesehatan','keterampilan'];
        $buku=DB::table('data')->where('kode_buku',$id)->first();
        return view ('edit',compact('buku','keterangan'));
    }
    public function update(Request $request,$id){
        $buku=DB::table('data')->where('kode_buku',$id)->first();
        DB::table('data')->where('kode_buku',$id)->update([
         'judul_buku'=> $request->judul_buku,
         'pengrang'=> $request->pengrang,
         'penerbit'=> $request->penerbit,
         'tahun_penerbit'=> $request->tahun_penerbit,
         'kategori'=> $request->kategori,


        ]);
        return redirect()->route('buku')->with('success','data buku berhasil diperbarui');
    }
    public function destroy($id){
        $buku= DB::table('data')->where('kode_buku',$id)->first();
        // dd($barang);
        DB::table('data')->where('kode_buku',$id)->delete();
        return redirect()->route('buku')->with('success','data buku berhasil diperbarui');
        
    }

}
