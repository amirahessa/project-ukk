@extends('layout.appadmin')

@section('title', 'Halaman Tambah Buku')

@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2 class="mb-4 text-primary fw-bold">Form Tambah Data Buku</h2>

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="kode_buku" class="form-label">Kode Buku</label>
                <input type="text" name="kode_buku" id="kode_buku" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="judul_buku" class="form-label">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="pengrang" class="form-label">Pengarang</label>
                <input type="text" name="pengrang" id="pengrang" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="penerbit" class="form-label">Penerbit</label>
                <input type="text" name="penerbit" id="penerbit" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tahun_penerbit" class="form-label">Tahun Penerbit</label>
                <input type="number" name="tahun_penerbit" id="tahun_penerbit" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Novel">Novel</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Agama">Agama</option>
                    <option value="Anak-anak">Anak-anak</option>
                    <option value="Bahasa">Bahasa</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="keterampilan">keterampilan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="{{ route('buku') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</main>
@endsection
