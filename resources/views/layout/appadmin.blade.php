<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel Perpustakaan</title>

  <link rel="stylesheet" href="{{asset('css/bootstrap-icons.css')}}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fonts/bootstrap-icons.woff') }}">
  <link rel="stylesheet" href="{{ asset('fonts/bootstrap-icons.woff2') }}">
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <style>
    body {
      background-color: #f0f6ff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Sidebar */
    .sidebar {
      min-height: 100vh;
      height: auto;
      background: linear-gradient(180deg, #1e3c72, #2a5298);
      color: white;
      border-radius: 0 20px 20px 0;
      padding-top: 20px;
      position: sticky;       /* ✔ sidebar tetap di sisi kiri */
      top: 0;                 /* ✔ menempel di atas */
    }


    .sidebar h3 {
      font-weight: bold;
      font-size: 25px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 20px;
      margin: 8px 12px;
      border-radius: 12px;
      transition: background 0.3s ease;
    }

    /* animasi hanya teks */
    .sidebar a span {
      display: inline-block;
      transition: transform 0.3s ease, color 0.3s ease;
    }

    /* Hover: abu-abu */
    .sidebar a:hover {
      background: #3c537e; /* abu-abu stay */
      color: white;
    }
    .sidebar a:hover span {
      transform: translateX(5px);
      font-weight: 600;
    }
    
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">

      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
        <h3 class="text-center mb-4">
          <i class=""></i> Admin Perpustakaan
        </h3>

        <a href="{{route('dashboard')}}">
           <i class="bi bi-house-door-fill"></i><span>Dashboard</span>
        </a>

        <a href="{{ route('buku') }}">
           <i class="bi bi-book-fill"></i><span>Data Buku</span>
        </a>

        <a href="{{route('pengunjung')}}">
           <i class="bi bi-people-fill"></i><span>Pengunjung</span>
        </a>

        <a href="{{route('khusus')}}" >
           <i class="bi bi-gem"></i><span>Koleksi Khusus</span>
        </a>

        <a href="{{route('kegiatan')}}">
           <i class="bi bi-archive-fill"></i><span>Kegiatan Perpus</span>
        </a>

        <a href="{{route('pesan')}}" >
           <i class="bi bi-chat-dots-fill"></i><span>Kritik dan Saran</span>
        </a>
        <hr>
         <a href="{{route('login')}}" >
           <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
      

      </nav>

      @yield('content')

    </div>
  </div>
</body>
</html>
