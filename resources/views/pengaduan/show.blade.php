@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
    <h1 class="h2">Detail Pengaduan</h1>
    <div>
        <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pengaduan</h5>
                <span class="badge rounded-pill {{ $pengaduan->status == 'pending' ? 'bg-warning text-dark' : ($pengaduan->status == 'process' ? 'bg-info text-dark' : 'bg-success text-white') }}">
                    {{ ucfirst($pengaduan->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Dibuat</div>
                    <div class="col-md-8">{{ $pengaduan->created_at->format('d F Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kategori</div>
                    <div class="col-md-8">{{ $pengaduan->kategori->nama }}</div>
                </div>
                {{-- PETA LOKASI PENGADUAN (Leaflet) --}}
                @if($pengaduan->latitude && $pengaduan->longitude)
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Lokasi</div>
                        <div class="col-md-8">
                            <div class="mb-2">
                                <a href="https://maps.google.com/?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}"
                                    target="_blank" rel="noopener">
                                        {{ rtrim(rtrim(number_format($pengaduan->latitude, 7, '.', ''), '0'), '.') }},
                                        {{ rtrim(rtrim(number_format($pengaduan->longitude, 7, '.', ''), '0'), '.') }}
                                </a>
                            </div>
                            <div id="map-detail" style="height: 380px;" class="rounded border"></div>
                        </div>
                    </div>

                    @push('scripts')
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const lat = {{ $pengaduan->latitude }};
                            const lng = {{ $pengaduan->longitude }};
                            const map = L.map('map-detail').setView([lat, lng], 16);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '© OpenStreetMap'
                            }).addTo(map);
                            L.marker([lat, lng]).addTo(map);
                            // Perbaikan render jika peta ada di dalam card/tab
                            setTimeout(() => { map.invalidateSize(); }, 150);
                        });
                    </script>
                @endpush
            @endif

                @if(auth()->user()->isAdmin())
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Pasien</div>
                    <div class="col-md-8">{{ $pengaduan->user->name ?? ($pengaduan->chatSessions->first()->nama_pengadu ?? 'N/A') }}</div>
                </div>
                @endif
                 @if($pengaduan->tanggal_kunjungan)
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Kunjungan</div>
                    <div class="col-md-8">{{ \Carbon\Carbon::parse($pengaduan->tanggal_kunjungan)->format('d F Y') }}</div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Isi Pengaduan</div>
                    <div class="col-md-8">
                        <p>{{ $pengaduan->isi_keluhan }}</p>
                    </div>
                </div>
                @if($pengaduan->bukti)
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Bukti</div>
                    <div class="col-md-8">
                        @if(in_array(strtolower(pathinfo(storage_path('app/public/' . $pengaduan->bukti), PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']))
                        <a href="{{ asset('storage/' . $pengaduan->bukti) }}" data-bs-toggle="modal" data-bs-target="#buktiModal">
                            <img src="{{ asset('storage/' . $pengaduan->bukti) }}" alt="Bukti Pengaduan" class="img-fluid rounded" style="max-height: 200px; cursor: pointer; border:1px solid #ddd;">
                        </a>
                        <div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
                          <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="buktiModalLabel">Bukti Pengaduan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $pengaduan->bukti) }}" alt="Bukti Pengaduan" class="img-fluid rounded">
                              </div>
                            </div>
                          </div>
                        </div>
                        @elseif(strtolower(pathinfo(storage_path('app/public/' . $pengaduan->bukti), PATHINFO_EXTENSION)) === 'pdf')
                        <a href="{{ asset('storage/' . $pengaduan->bukti) }}" class="btn btn-outline-primary" target="_blank">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Lihat Bukti PDF
                        </a>
                        @else
                        <a href="{{ asset('storage/' . $pengaduan->bukti) }}" class="btn btn-outline-secondary" target="_blank">
                            <i class="bi bi-file-earmark-arrow-down me-2"></i> Unduh Bukti
                        </a>
                        @endif
                    </div>
                </div>
                @endif
                
                @if(auth()->user()->isAdmin())
                <div class="mt-4 p-3 bg-light rounded border">
                    <h6 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Update Status Pengaduan</h6>
                    <form action="{{ route('pengaduan.updateStatus', $pengaduan) }}" method="POST" class="d-flex">
                        @csrf
                        @method('PATCH')
                        <select class="form-select me-2" name="status" {{ $pengaduan->status == 'resolved' ? 'disabled' : '' }}>
                            <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="process" {{ $pengaduan->status == 'process' ? 'selected' : '' }}>Diproses</option>
                            <option value="resolved" {{ $pengaduan->status == 'resolved' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <button type="submit" class="btn btn-primary" {{ $pengaduan->status == 'resolved' ? 'disabled' : '' }}>Update</button>
                    </form>
                     @if ($pengaduan->status == 'resolved')
                        <small class="text-muted d-block mt-2">Status pengaduan sudah "Selesai" dan tidak dapat diubah lagi.</small>
                    @endif
                </div>
                @endif
            </div>
        </div>

        @if($pengaduan->chatSessions()->exists() && (auth()->user()->isAdmin() || (auth()->user()->isPasien() && $pengaduan->user_id == auth()->id())) && $pengaduan->status == 'process')
            <div class="mb-4">
                <a href="{{ route('chat.show', $pengaduan->chatSessions()->first()->id) }}" class="btn btn-info w-100">
                    <i class="bi bi-chat-dots-fill me-2"></i> Lanjutkan Diskusi di Chat
                </a>
            </div>
        @endif

        @if(!$pengaduan->chatSessions()->exists())
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Diskusi Tambahan</h5>
            </div>
            <div class="card-body">
                @if($pengaduan->status == 'pending' && auth()->user()->isPasien())
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Pengaduan Anda sedang menunggu ditindaklanjuti oleh petugas. Anda dapat mengirim pesan setelah pengaduan diproses.
                    </div>
                @elseif($pengaduan->status == 'pending' && auth()->user()->isAdmin())
                     <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Harap ubah status pengaduan menjadi "Diproses" terlebih dahulu untuk memulai diskusi dengan pasien.
                    </div>
                @elseif($pengaduan->status == 'resolved')
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Pengaduan ini telah selesai ditangani. Diskusi tambahan ditutup.
                    </div>
                @endif

                @if($pengaduan->responses->isEmpty() && $pengaduan->status !== 'pending')
                <div class="text-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-chat-dots text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <p class="text-muted">Belum ada respon untuk pengaduan ini.</p>
                </div>
                @else
                <div class="mb-4">
                    @foreach($pengaduan->responses as $response)
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="avatar-circle {{ $response->user->isAdmin() ? 'bg-primary' : ($response->user->isPasien() ? 'bg-success' : 'bg-secondary') }} text-white">
                                {{ strtoupper(substr($response->user->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <strong>{{ $response->user->name }}</strong>
                                    <span class="badge rounded-pill {{ $response->user->isAdmin() ? 'bg-primary' : ($response->user->isPasien() ? 'bg-success' : 'bg-secondary') }} ms-2">
                                        {{ ucfirst($response->user->role) }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $response->created_at->format('d/m/Y') }}</small>
                            </div>
                            <div class="bg-light p-3 rounded">
                                {{ $response->isi_response }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                @if( (auth()->user()->isAdmin() || (auth()->user()->isPasien() && $pengaduan->user_id == auth()->id())) && $pengaduan->status == 'process' )
                        <hr>
                        <form action="{{ route('response.store', $pengaduan) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="isi_response" class="form-label fw-bold">Tambahkan Respon</label>
                                <textarea class="form-control" id="isi_response" name="isi_response" rows="3" placeholder="Ketik respon Anda di sini..." required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-send me-2"></i> Kirim
                                </button>
                            </div>
                        </form>
                @endif
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Status</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex align-items-center {{ $pengaduan->status == 'pending' ? 'active text-dark fw-bold' : '' }}" 
                         style="{{ $pengaduan->status == 'pending' ? 'background-color: #ffc107; border-color: #ffc107;' : '' }}">
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px; background-color: {{ $pengaduan->status == 'pending' ? 'white' : '#e9ecef' }}; color: {{ $pengaduan->status == 'pending' ? '#ffc107' : '#6c757d' }}">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Pending</h6>
                            <small class="{{ $pengaduan->status == 'pending' ? '' : 'text-muted' }}">Pengaduan menunggu tindak lanjut</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex align-items-center {{ $pengaduan->status == 'process' ? 'active text-dark fw-bold' : '' }}"
                         style="{{ $pengaduan->status == 'process' ? 'background-color: #0dcaf0; border-color: #0dcaf0;' : '' }}">
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px; background-color: {{ $pengaduan->status == 'process' ? 'white' : '#e9ecef' }}; color: {{ $pengaduan->status == 'process' ? '#0dcaf0' : '#6c757d' }}">
                            <i class="bi bi-gear"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Diproses</h6>
                            <small class="{{ $pengaduan->status == 'process' ? '' : 'text-muted' }}">Pengaduan sedang ditindaklanjuti</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex align-items-center {{ $pengaduan->status == 'resolved' ? 'active text-dark fw-bold' : '' }}"
                         style="{{ $pengaduan->status == 'resolved' ? 'background-color: #198754; border-color: #198754;' : '' }}">
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px; background-color: {{ $pengaduan->status == 'resolved' ? 'white' : '#e9ecef' }}; color: {{ $pengaduan->status == 'resolved' ? '#198754' : '#6c757d' }}">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Selesai</h6>
                            <small class="{{ $pengaduan->status == 'resolved' ? '' : 'text-muted' }}">Pengaduan telah ditangani</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(auth()->user()->isPasien() && $pengaduan->status == 'resolved')
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Berikan Feedback Anda</h5>
            </div>
            <div class="card-body text-center">
                <p>Pengaduan Anda telah selesai ditangani. Partisipasi Anda dalam mengisi kuesioner kepuasan akan sangat membantu kami untuk terus meningkatkan kualitas layanan.</p>
                <p class="mb-2">Silakan klik tombol di bawah ini untuk mengisi kuesioner:</p>
                <a href="https://docs.google.com/forms/d/e/1FAIpQLScDex1tnt9tAhhuqrVzUVnSg2BSSmfi8gQkRGypbQtmH_SQTw/viewform?usp=header" class="btn btn-success mt-2" target="_blank">
                    <i class="bi bi-pencil-square me-2"></i> Isi Kuesioner Kepuasan
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }
    .list-group-item.active small {
        color: #333 !important;
    }
</style>
@endsection