@extends('layout.appadmin')

@section('title','Halaman Edit Koleksi Khusus')
 
@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2 class="mb-4 text-primary fw-bold">Form Edit Koleksi Khusus</h2>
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

        <form action="{{ route('koleksi.update', $khusus->kode_koleksi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kode_koleksi" class="form-label">Kode Koleksi</label>
                <input type="text" name="kode_koleksi" id="kode_koleksi" class="form-control"
                    value="{{ old('kode_koleksi', $khusus->kode_koleksi) }}" required>
            </div>

            <div class="mb-3">
                <label for="judul_koleksi" class="form-label">Judul Koleksi</label>
                <input type="text" name="judul_koleksi" id="judul_koleksi" class="form-control"
                    value="{{ old('judul_koleksi', $khusus->judul_koleksi) }}" required>
            </div>

            <div class="mb-3">
                <label for="jenis_koleksi" class="form-label">Jenis Koleksi</label>
                <select name="jenis_koleksi" id="jenis_koleksi" class="form-control" required>
                    @foreach($jenis as $j)
                        <option value="{{ $j }}" {{ old('jenis_koleksi', $khusus->jenis_koleksi) == $j ? 'selected' : '' }}>
                            {{ $j }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="pengarang" class="form-label">Pengarang</label>
                <input type="text" name="pengarang" id="pengarang" class="form-control"
                    value="{{ old('pengarang', $khusus->pengarang) }}" required>
            </div>

            <div class="mb-3">
                <label for="kondisi" class="form-label">Kondisi</label>
                <select name="kondisi" id="kondisi" class="form-control" required>
                    @foreach($kondisi as $k)
                        <option value="{{ $k }}" {{ old('kondisi', $khusus->kondisi) == $k ? 'selected' : '' }}>
                            {{ ucfirst($k) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="{{ route('khusus') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</main>
@endsection
