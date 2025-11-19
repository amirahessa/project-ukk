@extends('layout.appuser')

@section('title','Daftar Buku')

@section('content')
<div class="container">
    <h2 class="text-center mb-4 fw-bold">
        <i class="bi bi-journal-bookmark"></i> Daftar Buku
    </h2>

    <!-- 🔍 Form Pencarian -->
    <div class="d-flex justify-content-center mb-4">
        <form action="{{ route('daftar') }}" method="GET" class="d-flex w-50">
            <input type="text" name="search" class="form-control me-2"
                placeholder="Cari judul, pengarang, atau kategori..."
                value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="table-responsive shadow-sm rounded-3 mt-3">
       <table class="table table-bordered table-hover align-middle text-center">
             <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_buku }}</td>
                        <td>{{ $item->judul_buku }}</td>
                        <td>{{ $item->pengrang }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_penerbit }}</td>
                        <td>
      <span class="badge-kategori {{ strtolower($item->kategori) }}">
        {{ ucfirst($item->kategori) }}
    </span>
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada data ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
