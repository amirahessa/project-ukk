<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\create;

class KegiatanController extends Controller
{
      public function create(){
        return view('tambahkegiatan');
    }
    public function kegiatan(){
    $kegiatan = DB::table('kegiatan')->get(); // ambil data semua kegiatan
    return view('kegiatan', compact('kegiatan')); // kirim ke view
}

    public function store(Request $request){
         
        DB::table('kegiatan')->insert([
          'Nama_kegiatan' => $request->nama_kegiatan,
          'tanggal'       => $request->tanggal,
          'tempat'        => $request->tempat,
          'status'        => $request->status,

        ]);

        return redirect()->route('kegiatan')->with('success','data berhasil ditambhkan');
        }

    public function edit($id){
        $status=['terjadwal','selesai','dibatalkan'];
        $kegiatan=DB::table('kegiatan')->where('id',$id)->first();
        return view ('editkegiatan',compact('kegiatan','status'));
    }
    public function update(Request $request,$id){
        $kegiatan=DB::table('kegiatan')->where('id',$id)->first();
        DB::table('kegiatan')->where('id',$id)->update([
          'Nama_kegiatan' => $request->Nama_kegiatan,
          'tanggal'       => $request->tanggal,
          'tempat'        => $request->tempat,
          'status'        => $request->status,


        ]);
        return redirect()->route('kegiatan')->with('success','data berhasil diperbarui');
    }
    public function destroy($id){
        $pengunjung= DB::table('kegiatan')->where('id',$id)->first();
        // dd($barang);
        DB::table('kegiatan')->where('id',$id)->delete();
        return redirect()->route('kegiatan')->with('success','data berhasil dihapus');
        
    }

}

