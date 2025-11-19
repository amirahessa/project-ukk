@extends('layout.appadmin')

@section('title', 'Halaman Tambah Pengunjung')

@section('content')
<main class="py-4 px-md-4 ml-sm-auto col-lg-10">
    <h2 class="mb-4 text-primary fw-bold">Form Tambah Data Pengunjung</h2>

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

        <form action="{{ route('pengunjung.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_pengunjung" class="form-label">Nama Pengunjung</label>
                <input type="text" name="nama_pengunjung" id="nama_pengunjung" class="form-control" required>
            </div>


            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" name="kelas" id="kelas" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="keperluan" class="form-label">Keperluan</label>
                <select name="keperluan" id="keperluan" class="form-select" required>
                    <option value="">-- Pilih Keperluan --</option>
                    <option value="Membaca Buku">Membaca Buku</option>
                    <option value="Mengerjakan Tugas">Mengerjakan Tugas</option>
                    <option value="Meminjam Buku">Meminjam Buku</option>
                    <option value="Mengembalikan Buku">Mengembalikan Buku</option>
                    <option value="Diskusi">Diskusi</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="{{ route('pengunjung') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</main>
@endsection
