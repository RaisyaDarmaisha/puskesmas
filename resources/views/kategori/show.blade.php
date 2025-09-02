@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2">Detail Kategori: {{ $kategori->nama }}</h1>
        <p class="text-muted">{{ $kategori->deskripsi ?? 'Tidak ada deskripsi' }}</p>
    </div>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengaduan ({{ $pengaduans->total() }})</h5>
    </div>
    <div class="card-body p-0">
        @if($pengaduans->isEmpty())
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                </div>
                <h5>Tidak Ada Pengaduan</h5>
                <p class="text-muted">Belum ada pengaduan untuk kategori ini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Isi Pengaduan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduans as $pengaduan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                            <td>{{ $pengaduan->user->name }}</td>
                            <td>{{ Str::limit($pengaduan->isi_keluhan, 50) }}</td>
                            <td>
                                @if($pengaduan->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                                @elseif($pengaduan->status == 'process')
                                <span class="badge bg-info">Diproses</span>
                                @else
                                <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="m-3">
                {{ $pengaduans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection