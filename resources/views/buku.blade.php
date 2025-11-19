@extends('layout.appadmin')

@section('title','halaman dashboard')
 
@section('content')
<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10">
   @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
   <h2 class="mb-4 text-primary fw-bold text-center">
    <i class="bi bi-book"> </i> Data Buku
  </h2>

<div class="d-flex">
  <button class="btn btn-primary ms-auto">
   <a href="{{ route('buku.create') }}" class="btn bi bi-book btn-primary"> Tambah Buku</a>
  </button>
</div>
<br>
   <div class="table-responsive shadow-sm rounded">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-primary text-center">
      <tr>
        <th>No</th>
        <th>Kode buku</th>
        <th>Judul buku</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Tahun Terbit</th>
        <th>Kategori</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    @foreach ($tambah as $iteam)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td> {{ $iteam->kode_buku}} </td>
                        <td> {{ $iteam->judul_buku}} </td>
                        <td> {{ $iteam->pengrang }} </td>
                        <td> {{ $iteam->penerbit }} </td>
                        <td> {{ $iteam->tahun_penerbit }} </td>
                        <td> {{ $iteam->kategori}} </td>
                        <td>
                            <!-- Tombol Edit --> 
                            <a href="{{ route('edit.u',$iteam->kode_buku) }}" 
                              class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i> 
                            </a>
 
   
                            <!-- Tombol Hapus -->
                            <form action="{{ route('delete.buku',$iteam->kode_buku) }}" method="post" class="d-inline">
                             @csrf 
                             @method('DELETE')
                             <button type="submit"  class="btn btn-danger btn-sm" onclick="return confirm('apakah anda yakin ingin menghapus data ini?')">
                             <i class="bi bi-trash"></i> 
                           </button>
                         </form>
                        </td>
                    </tr>
                    @endforeach
                  </tbody>
  </table>
</main>


    </tbody>
  </table>
</main>

@endsection