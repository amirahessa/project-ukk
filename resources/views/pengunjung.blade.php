@extends('layout.appadmin')

@section('title','halaman dashboard')

@section('content')

<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2 class="mb-4 text-primary fw-bold text-center">
      <i class="bi bi-people"></i> Data Pengunjung Perpustakaan
    </h2>

    <!-- Bagian pencarian & tombol -->
    <div class="row mb-3 align-items-center">
      <!-- Kolom pencarian di kiri -->
      <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
      </div>
      <!-- Tombol tambah di kanan -->
      <div class="col-md-6 col-sm-12 text-md-end">
        <button class="btn btn-primary ms-auto">
          <a href="{{ route('pengunjung.create') }}" class="btn bi bi-person-plus btn-primary"> Tambah Penggunjung</a>
        </button>
      </div>
    </div>

    <!-- Tabel pengunjung -->
    <div class="table-responsive shadow-sm rounded">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-primary text-center">
          <tr>
            <th>No</th>
            <th>Nama Pengunjung</th>
            <th>Kelas</th>
            <th>Tanggal Kunjungan</th>
            <th>Keperluan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
    @foreach($pngnjng as $item)
        <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $item->nama_pengunjung }}</td>
            <td>{{ $item->kelas }}</td>
            <td>{{ $item->tanggal_kunjungan }}</td>
            <td>{{ $item->keperluan }}</td>

           <td>
                       <a href="{{ route('edit.pengunjung',$item->nama_pengunjung) }}" class="btn btn-warning btn-sm">  
                        <i class="bi bi-pencil-square"></i></a>

                        <form action="{{ route('delete.pengunjung',$item->nama_pengunjung) }}" method="post" class="d-inline">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash"></i> 
                                    </button>
                        </form>
                          
           </td>
        </tr>
    @endforeach
    </tbody>
  </table>

</main>
@endsection