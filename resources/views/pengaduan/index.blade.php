@extends('layouts.app')

@section('content')
@if(auth()->user()->isPasien())
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Riwayat Pengaduan Saya</h1>
        {{-- Tombol Buat Pengaduan Baru di sini dihilangkan --}}
    </div>
    
    @if($pengaduans->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-chat-square-text display-1 text-muted mb-3"></i>
                <h4 class="card-title">Belum Ada Riwayat Pengaduan</h4>
                <p class="text-muted mb-4">Anda belum membuat pengaduan apapun. Silakan gunakan fitur Chat untuk menyampaikan pengaduan atau masukan Anda.</p>
                {{-- Tombol Buat Pengaduan Sekarang di sini dihilangkan, user diarahkan ke chat global --}}
                <a href="{{ route('chat.index') }}" class="btn btn-primary px-4">
                    <i class="bi bi-chat-dots-fill me-2"></i> Buka Chat
                </a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach($pengaduans as $pengaduan)
            <div class="col">
                <div class="card h-100 shadow-sm pengaduan-card-item">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-primary fw-semibold">{{ $pengaduan->kategori->nama }}</h6>
                        <span class="badge rounded-pill 
                            @if($pengaduan->status == 'pending') bg-warning text-dark
                            @elseif($pengaduan->status == 'process') bg-info text-dark
                            @else bg-success
                            @endif">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{{ Str::limit($pengaduan->isi_keluhan, 150) }}</p>
                        @if($pengaduan->bukti)
                        <small class="text-muted d-block mb-2"><i class="bi bi-paperclip"></i> Ada lampiran bukti</small>
                        @endif
                         @if($pengaduan->tanggal_kunjungan)
                        <small class="text-muted d-block mb-2"><i class="bi bi-calendar-event"></i> Tanggal Kunjungan: {{ \Carbon\Carbon::parse($pengaduan->tanggal_kunjungan)->format('d M Y') }}</small>
                        @endif
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $pengaduan->created_at->format('d M Y, H:i') }}</small>
                        <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye-fill me-1"></i> Detail Pengaduan
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $pengaduans->links() }}
        </div>
    @endif

<style>
.pengaduan-card-item {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.pengaduan-card-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
</style>

@else 
    {{-- Tampilan untuk Admin tetap sama, tidak diubah di sini --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Daftar Pengaduan</h1>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-funnel me-1"></i> Filter Status
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <li><a class="dropdown-item" href="{{ route('pengaduan.index') }}">Semua</a></li>
                    <li><a class="dropdown-item" href="{{ route('pengaduan.index', ['status' => 'pending']) }}">Pending</a></li>
                    <li><a class="dropdown-item" href="{{ route('pengaduan.index', ['status' => 'process']) }}">Diproses</a></li>
                    <li><a class="dropdown-item" href="{{ route('pengaduan.index', ['status' => 'resolved']) }}">Selesai</a></li>
                </ul>
            </div>
            <form class="d-none d-md-flex" method="GET" action="{{ route('pengaduan.index') }}">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari pengaduan..." name="search" value="{{ request('search') }}">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if($pengaduans->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Tidak Ada Pengaduan</h5>
                    <p class="text-muted">Tidak ada pengaduan yang ditemukan.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduans as $pengaduan)
                            <tr>
                                {{-- # --}}
                                <td>{{ $loop->iteration + $pengaduans->firstItem() - 1 }}</td>

                                {{-- Tanggal --}}
                                <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>

                                {{-- Pasien --}}
                                <td>{{ $pengaduan->user->name ?? ($pengaduan->chatSessions->first()->nama_pengadu ?? 'N/A') }}</td>

                                {{-- Kategori --}}
                                <td>{{ $pengaduan->kategori->nama }}</td>

                                <td class="text-center">
                                    @php
                                        // pakai koordinat dari pengaduan; kalau kosong, fallback ke chat session terakhir
                                        $lat = $pengaduan->latitude ?: optional($pengaduan->latestChatSession)->latitude;
                                        $lng = $pengaduan->longitude ?: optional($pengaduan->latestChatSession)->longitude;
                                    @endphp

                                    @if($lat && $lng)
                                        <a  href="https://www.google.com/maps?q={{ $lat }},{{ $lng }}"
                                            target="_blank" rel="noopener"
                                            class="btn btn-sm btn-light border"
                                            title="Buka lokasi">
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                        </a>
                                        {{-- kalau mau emoji saja, bisa ganti ikon di atas jadi: 📍 --}}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($pengaduan->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($pengaduan->status == 'process')
                                        <span class="badge bg-info text-dark">Diproses</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-primary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $pengaduans->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
@endif
@endsection