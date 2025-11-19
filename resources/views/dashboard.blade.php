@extends('layout.appadmin')

@section('title', 'Dashboard')

@section('content')

{{-- Google Font (tidak termasuk CSS manual) --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10" style="font-family: 'Poppins', sans-serif;">
    <div class="alert alert-primary shadow-sm">
        <i class="bi bi-info-circle-fill"></i> Selamat Datang di Panel Admin.
    </div>

    <div class="row text-center mt-4">

        <!-- Total Buku -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body py-4">
                    <div class="mb-2">
                        <i class="bi bi-journal-bookmark fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-semibold ">Total Buku</h5>
                    <h2 class="fw-bold text-primary">{{ number_format($totalBuku) }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Pengunjung -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body py-4">
                    <div class="mb-2">
                        <i class="bi bi-people fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-semibold">Total Pengunjung</h5>
                    <h2 class="fw-bold text-success">{{ number_format($totalPengunjung) }}</h2>
                </div>
            </div>
        </div>

        <!-- Buku Dipinjam -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body py-4">
                    <div class="mb-2">
                        <i class="bi bi-book fs-1 text-warning"></i>
                    </div>
                    <h5 class="fw-semibold">Buku Dipinjam</h5>
                    <h2 class="fw-bold text-warning">{{ number_format($bukuDipinjam) }}</h2>
                </div>
            </div>
        </div>

    </div>

</main>
@endsection
