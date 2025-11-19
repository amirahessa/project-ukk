@extends('layout.appadmin')

@section('title','halaman dashboard')
 
@section('content')
<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10">
   @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
   <h2 class="mb-4 text-primary fw-bold text-center">
   <i class="bi bi-gem"></i> Koleksi khusus
  </h2>

<div class="d-flex">
  <button class="btn btn-primary ms-auto">
   <a href="{{ route('koleksi.create') }}" class="btn bi bi-book btn-primary"> tambah data</a>
  </button>
</div>
<br>
  <div class="table-responsive shadow-sm rounded">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-primary text-center">
     <tr>
      <th>No</th>
      <th>Kode koleksi</th>
      <th>Judul Koleksi</th>
      <th>Jenis Koleksi</th>
      <th>Pengarang</th>
      <th>Kondisi</th>
      <th>Aksi</th>
    </thead>
   <tbody>
            @foreach( $koleksi as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->kode_koleksi }}</td>
                    <td>{{ $k->judul_koleksi }}</td>
                    <td>{{ $k->jenis_koleksi }}</td>
                    <td>{{ $k->pengarang }}</td>
                    <td>{{ $k->kondisi }}</td>
                    <td>
                        <a href="{{ route('koleksi.edit', $k->kode_koleksi) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> 
                        </a>

                        <form action="{{ route('koleksi.delete', $k->kode_koleksi) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="bi bi-trash3"></i> 
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>


  </table>
</main>

@endsection
