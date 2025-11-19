@extends('layout.appadmin')

@section('title', 'Halaman Tambah Koleksi Khusus')

@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2 class="mb-4 text-primary fw-bold">Form Tambah Koleksi Khusus</h2>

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

        <form action="{{ route('koleksi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="kode_koleksi" class="form-label">Kode Koleksi</label>
                <input type="text" name="kode_koleksi" id="kode_koleksi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="judul_koleksi" class="form-label">Judul Koleksi</label>
                <input type="text" name="judul_koleksi" id="judul_koleksi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="jenis_koleksi" class="form-label">Jenis Koleksi</label>
                <select name="jenis_koleksi" id="jenis_koleksi" class="form-select" required>
                    <option value="">-- Pilih Jenis Koleksi --</option>
                    <option value="Buku Langka">Buku Langka</option>
                    <option value="Naskah Kuno">Naskah Kuno</option>
                    <option value="Foto Lama">Foto Lama</option>
                    <option value="Karya Ilmiah">Karya Ilmiah</option>
                    <option value="Koleksi Digital">Koleksi Digital</option>
                    <option value="Dokumen Lokal">Dokumen Lokal</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="pengarang" class="form-label">Pengarang</label>
                <input type="text" name="pengarang" id="pengarang" class="form-control">
            </div>

            <div class="mb-3">
                <label for="kondisi" class="form-label">Kondisi</label>
                <select name="kondisi" id="kondisi" class="form-select" required>
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="rusak">Rusak</option>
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
