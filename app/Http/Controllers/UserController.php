<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function beranda() {
        return view('user.beranda');
    }

    public function buku() {
        return view('user.buku');
    }

    public function kategori() {
        return view('user.kategori');
    }

    public function kegiatan() {
        return view('user.kegiatan');
    }
    public function profil() {
        return view('user.profil');
    }

    public function ulasan() {
        return view('user.ulasan');
    }
}
