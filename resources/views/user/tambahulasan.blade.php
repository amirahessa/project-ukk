@extends('layout.appuser')

@section('title', 'Halaman Tambah Kritik & Saran')

@section('content')
<main class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="container d-flex justify-content-center">
        <div class="card shadow-lg border-0 rounded-4" style="max-width: 600px; width: 100%;">
            <div class="card-header bg-primary text-white text-center rounded-top-4">
                <h4 class="fw-semibold mb-0">
                    <i class="bi bi-chat-left-text me-2"></i> Form Tambah Kritik & Saran
                </h4>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kritik.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control form-control-lg" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label fw-semibold">Kelas</label>
                        <input type="text" name="kelas" id="kelas" class="form-control form-control-lg" placeholder="Contoh: XII RPL 1" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select form-select-lg" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="kritik">Kritik</option>
                            <option value="saran">Saran</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kritik_saran" class="form-label fw-semibold">Kritik / Saran</label>
                        <textarea name="kritik_saran" id="kritik_saran" class="form-control form-control-lg" rows="4" placeholder="Tulis kritik atau saran Anda di sini..." required></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
