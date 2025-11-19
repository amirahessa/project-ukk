<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title')</title>
  <link rel="stylesheet" href="{{asset('css/bootstrap-icons.css')}}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fonts/bootstrap-icons.woff') }}">
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <link rel="stylesheet" href="{{asset('css/kategori.css')}}">
  <link rel="stylesheet" href="{{asset('css/kegiatan.css')}}">
  <link rel="stylesheet" href="{{asset('css/ulasan.css')}}">
  <link rel="stylesheet" href="{{asset('css/profil.css')}}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background-color: #f9f9f9;
    }

    /* Navbar */
    .navbar {
      overflow: hidden;
      position: sticky;
      top: 0;
      z-index: 1000;
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.8);
      transition: all 0.3s ease;
      border-radius: 0 0 15px 15px;
      box-shadow: 0 1px 8px rgba(0, 0, 0, 0.1);
      padding: 15px 30px;
      width: 100%;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      color: #4B77BE !important;
    }

    .navbar-nav .nav-link {
      color: #333 !important;
      font-weight: 500;
      margin: 0 10px;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #4B77BE !important;
    }

    /* Hero section (gambar di bawah navbar) */
    .hero {
      height: 70vh;
      background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1200&q=80');
      background-size: cover;
      background-position: center;
      border-radius: 0 0 25px 25px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      text-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }

    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
      background: rgba(0,0,0,0.4);
      padding: 15px 25px;
      border-radius: 15px;
    }

    /* Konten bawah */
  .content {
 
  height: calc(100vh - 70px);
  overflow-y: auto; /* bagian ini yang bisa di-scroll */
  padding: 20px;
}
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      .navbar-nav {
        background-color: rgba(255,255,255,0.95);
        border-radius: 10px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
      <i class="bi bi-book-half me-2"></i> Perpustakaan Mini
    </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="{{ route('beranda') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('daftar') }}">Daftar Buku</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('kegiatanu') }}">Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('profil') }}">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('uulasan') }}">Ulasan</a></li>
        </ul>
      </div>
    </div>
  </nav>

 <div class="content">
  @yield('content')
 </div>
  
</body>
</html>

