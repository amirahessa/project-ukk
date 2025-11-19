<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserKegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = DB::table('kegiatan')->get();
        return view('user.kegiatan', compact('kegiatan'));
    }
}
