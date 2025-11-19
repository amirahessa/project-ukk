@extends('layout.appuser')

@section('title','beranda')
 
@section('content')
  <h2 class=""><i class="bi bi-info-circle-fill"></i> Tentang Kami</h2>
<div class="container">
    <div class="about-section">
      <div class="row align-items-center">
        <div class="col-md-6">
          <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" alt="Perpustakaan" class="img-fluid rounded-4 shadow-sm">
        </div>
        <div class="col-md-6">
          <h3>Perpustakaan Mini</h3>
          <p>
            Perpustakaan Mini adalah ruang baca sederhana yang menyediakan berbagai koleksi buku menarik untuk siswa. 
            Kami berdedikasi untuk menumbuhkan minat baca serta mempermudah akses informasi.
          </p>
          <p>
            Dengan suasana yang nyaman dan koleksi buku yang beragam — mulai dari novel, keterampilan, hingga buku pendidikan — 
            kami berharap dapat menjadi tempat belajar yang menyenangkan dan inspiratif.
          </p>
        </div>
      </div>
    </div>

    <!-- Visi & Misi -->
    <div class="vision-mission">
      <div class="row">
        <div class="col-md-6 mb-3 mb-md-0">
          <h4><i class="bi bi-eye-fill"></i> Visi</h4>
          <p>
            Menjadi pusat literasi unggul yang mendorong siswa untuk mencintai ilmu dan membaca sebagai gaya hidup.
          </p>
        </div>
        <div class="col-md-6">
          <h4><i class="bi bi-bullseye"></i> Misi</h4>
          <ul>
            <li>Menyediakan koleksi buku yang lengkap dan relevan.</li>
            <li>Mendorong kebiasaan membaca di semua lapisan siswa.</li>
            <li>Mengadakan kegiatan literasi dan edukatif secara rutin.</li>
          </ul>
        </div>
      </div>
    </div>
@endsection
