@extends('layout.appadmin')

@section('title','Halaman Edit Kegiatan')
 
@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2>Form Edit Kegiatan</h2>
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

        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="Nama_kegiatan" class="form-label">Nama Kegiatan</label>
                <input type="text" name="Nama_kegiatan" class="form-control" id="Nama_kegiatan"
                value="{{ old('Nama_kegiatan', $kegiatan->Nama_kegiatan) }}" required>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" id="tanggal"
                value="{{ old('tanggal', $kegiatan->tanggal) }}" required>
            </div>

            <div class="mb-3">
                <label for="tempat" class="form-label">Tempat</label>
                <input type="text" name="tempat" class="form-control" id="tempat"
                value="{{ old('tempat', $kegiatan->tempat) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-control">
                    @foreach($status as $s)
                        <option value="{{ $s }}" {{ old('status', $kegiatan->status) == $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kegiatan') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</main>
@endsection
