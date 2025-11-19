<?php

use Illuminate\Support\Facades\Route;

// =============================
// IMPORT SEMUA CONTROLLER
// =============================
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenggunjungController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KritikController;
use App\Http\Controllers\UserBukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserKegiatanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KoleksiController;


// Route::get('/', function () {
//     return view('welcome');
// })->name('homepage');


// =============================
// ROUTE AUTENTIKASI & DASHBOARD
// =============================
Route::get('/', [UserController::class, 'beranda'])->name('beranda');

Route::get('/login', [AuthController::class, 'index'])->name('login'); // untuk menampilkan form login
Route::post('/login', [AuthController::class, 'login'])->name('login.process'); // untuk memproses login
Route::get('/dashboard', [AuthController::class, 'dash'])->name('dashboard');

Route::get('/perpus', [AuthController::class, 'perpus'])->name('perpus');


// =============================
// ROUTE DATA BUKU (ADMIN)
// =============================
Route::get('/buku', [BukuController::class, 'buku'])->name('buku');
Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
Route::post('/buku/store', [BukuController::class, 'store'])->name('buku.store');
Route::get('/insert', [BukuController::class, 'insert'])->name('insert');
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('edit.u');
Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('update.buku');
Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy'])->name('delete.buku');


// =============================
// ROUTE DATA PENGUNJUNG
// =============================
Route::get('/pengunjung', [PenggunjungController::class, 'pengunjung'])->name('pengunjung');
Route::get('/pengunjung/create', [PenggunjungController::class, 'create'])->name('pengunjung.create');
Route::post('/pengunjung/store', [PenggunjungController::class, 'store'])->name('pengunjung.store');
Route::get('/tambah', [PenggunjungController::class, 'tambah'])->name('tambah');
Route::get('/pengunjung/edit/{id}', [PenggunjungController::class, 'edit'])->name('edit.pengunjung');
Route::put('/pengunjung/update/{id}', [PenggunjungController::class, 'update'])->name('update.pengunjung');
Route::delete('/pengunjung/delete/{id}', [PenggunjungController::class, 'destroy'])->name('delete.pengunjung');


// =============================
// ROUTE DATA KEGIATAN (ADMIN)
// =============================

// Menampilkan daftar kegiatan
Route::get('/kegiatan', [KegiatanController::class, 'kegiatan'])->name('kegiatan');

// Menampilkan form tambah kegiatan
Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');

// Menyimpan data kegiatan
Route::post('/kegiatan/store', [KegiatanController::class, 'store'])->name('kegiatan.store');

// Menampilkan form edit kegiatan
Route::get('/kegiatan/edit/{id}', [KegiatanController::class, 'edit'])->name('kegiatan.edit');

// Update data kegiatan
Route::put('/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');

// Hapus kegiatan
Route::delete('/kegiatan/delete/{id}', [KegiatanController::class, 'destroy'])->name('delete.kegiatan');


// =============================
// ROUTE DATA KOLEKSI
// =============================

// Halaman daftar koleksi
Route::get('/khusus', [KoleksiController::class, 'khusus'])->name('khusus');

// Halaman tambah koleksi
Route::get('/koleksi/create', [KoleksiController::class, 'create'])->name('koleksi.create');

// Simpan data koleksi baru
Route::post('/koleksi/store', [KoleksiController::class, 'store'])->name('koleksi.store');

// Halaman edit koleksi
Route::get('/koleksi/edit/{id}', [KoleksiController::class, 'edit'])->name('koleksi.edit');

// Update data koleksi
Route::put('/koleksi/update/{id}', [KoleksiController::class, 'update'])->name('koleksi.update');

// Hapus data koleksi
Route::delete('/koleksi/delete/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.delete');


// =============================
// ROUTE UNTUK HALAMAN USER
// =============================
// Route::get('/beranda', [UserController::class, 'beranda'])->name('beranda');
Route::get('/kategori', [UserController::class, 'kategori'])->name('kategori');
Route::get('/profil', [UserController::class, 'profil'])->name('profil');
Route::get('/ulasan', [UserController::class, 'ulasan'])->name('ulasan');

// Buku untuk user
Route::get('/daftar', [UserBukuController::class, 'index'])->name('daftar');

// Kegiatan untuk user
Route::get('/kegiatanu', [UserKegiatanController::class, 'index'])->name('kegiatanu');

// Halaman tambah ulasan user
Route::get('/tambahulasan', [AuthController::class, 'usert'])->name('tambahu');


// =============================
// ROUTE ULASAN & KRITIK SARAN
// =============================

// USER
Route::get('/ulasan', [KritikController::class, 'ulasanUser'])->name('uulasan');
Route::get('/ulasantambah', [KritikController::class, 'create'])->name('user.ulasan.create');
Route::post('/ulasan/simpan', [KritikController::class, 'store'])->name('user.ulasan.store');
Route::post('/ulasan/store', [KritikController::class, 'store'])->name('kritik.store');

// ADMIN
Route::get('/admin/pesan', [KritikController::class, 'pesanAdmin'])->name('pesan');
Route::delete('/admin/pesan/{id}', [KritikController::class, 'destroy'])->name('admin.pesan.destroy');


// =============================
// ROUTE ADMIN DASHBOARD
// =============================
Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

?>
