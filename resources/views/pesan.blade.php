@extends('layout.appadmin')

@section('title', 'Data Kritik & Saran')

@section('content')
<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10">

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <h2 class="mb-4 text-primary fw-bold text-center">
        <i class="bi bi-chat-dots-fill"></i> Data Ulasan Pengunjung
    </h2>

    @if ($saran->isEmpty())
        <div class="alert alert-info text-center">
            Belum ada data ulasan yang masuk.
        </div>
    @else
        <div class="table-responsive shadow-sm rounded-4">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Kritik / Saran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($saran as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->kelas }}</td>
                            <td>{{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $s->kategori == 'kritik' ? 'bg-danger' : 'bg-success' }}">
                                    {{ ucfirst($s->kategori) }}
                                </span>
                            </td>
                            <td>{{ $s->kritik_saran }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.pesan.destroy', $s->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection
