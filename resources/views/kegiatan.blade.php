@extends('layout.appadmin')

@section('title','halaman dashboard')
 
@section('content')
<main class="container-fluid py-4 px-md-4 ml-sm-auto col-lg-10">
   @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
   <h2 class="mb-4 text-primary fw-bold text-center">
   <i class="bi bi-calendar-event-fill"></i> Kegiatan Perpus
  </h2>

<div class="d-flex">
  <button class="btn btn-primary ms-auto">
   <a href="{{ route('kegiatan.create') }}" class="btn bi bi-book btn-primary"> tambah data</a>
  </button>
</div>
<br>
  <div class="table-responsive shadow-sm rounded">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-primary text-center">
     <tr>
         <th>No</th>
         <th>Nama Kegiatan</th>
         <th>Tanggal</th>
         <th>Tempat</th>
         <th>Status</th>
         <th>Aksi</th>
     </tr>
    </thead>
    <tbody>
           @foreach($kegiatan as $k)
           <tr>
                   <th scope="row">{{ $loop->iteration }}</th>
                   <td>{{ $k->Nama_kegiatan }}</td>
                   <td>{{ $k->tanggal }}</td>
                   <td>{{ $k->tempat }}</td>
                   <td>{{ $k->status }}</td>
                   <td> 
                         <a href="{{ route('kegiatan.edit',$k->id) }}" class="btn btn-warning btn-sm">
                         <i class="bi bi-pencil-square"></i></a>

                         <form action="{{ route('delete.kegiatan',$k->id) }}" method="post" class="d-inline">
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



  </table>
</main>

@endsection
