@extends('layout.appadmin')

@section('title','halaman customers')
 
@section('content')
      <main class="py-4 px-md-4 ml-sm-auto col-lg-10">
        <h2>Form edit buku</h2>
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

    <form action="{{ route('update.buku',$buku->kode_buku) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="kode_buku" class="form-label">Kode buku</label>
            <input type="text" name="kode_buku" class="form-control" id="kode_buku"
            value="{{ old('kode_buku',$buku->kode_buku) }}"disable>
        </div>
        <div class="mb-3">
            <label for="judul_buku" class="form-label">Judul buku</label>
            <input type="text" name="judul_buku" class="form-control" id="judul_buku"
            value="{{ old('judul_buku',$buku->judul_buku) }} " required>
        </div>
        <div class="mb-3">
            <label for="pengarang" class="form-label">pengarang</label>
            <input type="text" name="pengrang" class="form-control" id="pengarang"
            value="{{ old('pengarang',$buku->pengrang) }}"required>
        </div>
        <div class="mb-3">
            <label for="tahun_terbit" class="form-label">tahun_terbit</label>
            <input type="number" name="tahun_penerbit" class="form-control" id="tahun_terbit"
            value="{{ old('tahun_penerbit',$buku->tahun_penerbit) }}"required>
        </div>
        <div class="mb-3">
            <label for="penerbit" class="form-label">penerbit</label>
            <input type="text" name="penerbit" class="form-control" id="penerbit"
            value="{{ old('penerbit',$buku->penerbit) }}"required>
        </div>
        <div class="mb-3">
            <label for="kategori" class="form-label">kategori</label>
            <select name="kategori" class="form-control">
                @foreach($keterangan as $k)
                <option value="{{ $k }}"
                {{ old('kategori', $buku->kategori)==$k ? 'selected' : '' }}>{{ $k }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('buku') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main>
@endsection

