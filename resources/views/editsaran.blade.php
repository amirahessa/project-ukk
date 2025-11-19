@extends('layout.appadmin')

@section('title','Halaman Edit Kritik & Saran')
 
@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2>Form Edit Kritik & Saran</h2>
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

        <form action="{{ route('update.kritik', $kritik->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" id="nama"
                    value="{{ old('nama', $kritik->nama) }}" required>
            </div>

            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" id="kelas"
                    value="{{ old('kelas', $kritik->kelas) }}" required>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" id="tanggal"
                    value="{{ old('tanggal', $kritik->tanggal) }}" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" class="form-control">
                    @foreach($kategori as $k)
                        <option value="{{ $k }}" {{ old('kategori', $kritik->kategori) == $k ? 'selected' : '' }}>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="kritik_saran" class="form-label">Kritik / Saran</label>
                <textarea name="kritik_saran" id="kritik_saran" class="form-control" rows="4" required>{{ old('kritik_saran', $kritik->kritik_saran) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kritik') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</main>
@endsection
