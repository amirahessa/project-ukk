@extends('layout.appuser')

@section('title', 'Ulasan Pengunjung')

@section('content')
<main class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-chat-left-text-fill"></i> Ulasan & Masukan Pengunjung
        </h2>
        <p class="text-muted">Berbagai pendapat dan masukan dari pengunjung</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('user.ulasan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Ulasan
        </a>
    </div>

    @if ($saran->isEmpty())
        <div class="alert alert-info text-center">
            Belum ada ulasan yang dikirim.
        </div>
    @else
        <div class="row g-4">
            @foreach ($saran as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100 rounded-4">
                        <div class="card-header 
                            {{ $item->kategori == 'kritik' ? 'bg-danger' : 'bg-success' }} 
                            text-white rounded-top-4">
                            <strong>{{ ucfirst($item->kategori) }}</strong>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-1 text-primary">
                                <i class="bi bi-person-fill"></i> {{ $item->nama }}
                            </h5>
                            <p class="mb-1 text-muted">
                                <i class="bi bi-mortarboard-fill"></i> {{ $item->kelas }}
                            </p>
                            <p class="mb-2 text-muted small">
                                <i class="bi bi-calendar-event"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            </p>
                            <hr>
                            <p class="card-text text-dark">
                                “{{ $item->kritik_saran }}”
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection
