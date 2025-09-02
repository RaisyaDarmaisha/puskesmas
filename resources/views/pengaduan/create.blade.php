@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Buat Pengaduan Baru</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="kategori_id" class="form-label">Kategori</label>
                <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="isi_keluhan" class="form-label">Isi Pengaduan</label>
                <textarea class="form-control @error('isi_keluhan') is-invalid @enderror" id="isi_keluhan" name="isi_keluhan" rows="5" required>{{ old('isi_keluhan') }}</textarea>
                @error('isi_keluhan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="bukti" class="form-label">Bukti (opsional)</label>
                <input type="file" class="form-control @error('bukti') is-invalid @enderror" id="bukti" name="bukti">
                <div class="form-text">File yang diperbolehkan: JPG, PNG, PDF. Maksimal ukuran: 2MB.</div>
                @error('bukti')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
            </div>
        </form>
    </div>
</div>
@endsection