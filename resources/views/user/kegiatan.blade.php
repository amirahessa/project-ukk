@extends('layout.appuser')

@section('title', 'Daftar Kegiatan')

@section('content')
<div class="container">
    <h2 class="text-center mb-4 fw-bold">
        <i class="bi bi-calendar-event"></i> Daftar Kegiatan
    </h2>

    <div class="row">
        @forelse ($kegiatan as $item)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold mb-2">
                            {{ $item->Nama_kegiatan }}
                        </h5>
                        <p class="card-text mb-1">
                            <i class="bi bi-calendar"></i> {{ $item->tanggal }}
                        </p>
                        <p class="card-text mb-1">
                            <i class="bi bi-geo-alt"></i> {{ $item->tempat }}
                        </p>

                        @if ($item->status == 'terjadwal')
                            <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                        @elseif ($item->status == 'selesai')
                            <span class="badge bg-success">{{ $item->status }}</span>
                        @else
                            <span class="badge bg-danger">{{ $item->status }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada kegiatan yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
