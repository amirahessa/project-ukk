@extends('layout.appadmin')

@section('title','Halaman Edit Pengunjung')
 
@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2>Form Edit Pengunjung</h2>
<div class="container-fluid">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('update.pengunjung',$pengunjung->nama_pengunjung) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Pengunjung</label>
            <input type="text" name="nama_pengunjung" class="form-control"
            value="{{ old('nama_pengunjung',$pengunjung->nama_pengunjung) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control"
            value="{{ old('kelas',$pengunjung->kelas) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan" class="form-control"
            value="{{ old('tanggal_kunjungan',$pengunjung->tanggal_kunjungan) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keperluan</label>
            <select name="keperluan" class="form-control">
                @foreach($keperluan as $k)
                <option value="{{ $k }}"
                {{ old('keperluan', $pengunjung->keperluan)==$k ? 'selected' : '' }}>
                {{ $k }}
                </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pengunjung') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main>
@endsection
