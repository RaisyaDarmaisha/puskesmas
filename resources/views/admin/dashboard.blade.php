@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <h1 class="h2 mb-0">Dashboard Admin</h1>
        <p class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}</p>
    </div>
    <div class="btn-toolbar">
        <a href="{{ route('pengaduan.index') }}" class="btn btn-primary me-2">
            <i class="bi bi-chat-square-text me-2"></i> Lihat Pengaduan
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card h-100">
            <div class="stat-card stat-card-primary">
                <div>
                    <h5 class="mb-1">Total Pengaduan</h5>
                    <h2 class="mb-0">{{ $total_pengaduan }}</h2>
                </div>
                <i class="bi bi-chat-left-text"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card h-100">
            <div class="stat-card stat-card-warning">
                <div>
                    <h5 class="mb-1">Pengaduan Pending</h5>
                    <h2 class="mb-0">{{ $pending_pengaduan }}</h2>
                </div>
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card h-100">
            <div class="stat-card stat-card-info">
                <div>
                    <h5 class="mb-1">Pengaduan Diproses</h5>
                    <h2 class="mb-0">{{ $process_pengaduan }}</h2>
                </div>
                <i class="bi bi-gear"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card h-100">
            <div class="stat-card stat-card-success">
                <div>
                    <h5 class="mb-1">Pengaduan Selesai</h5>
                    <h2 class="mb-0">{{ $resolved_pengaduan }}</h2>
                </div>
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pengaduan Terbaru</h5>
                <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latest_pengaduans as $pengaduan)
                            <tr>
                                <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                                <td>{{ $pengaduan->user->name }}</td>
                                <td>{{ $pengaduan->kategori->nama }}</td>
                                
                                <td class="text-nowrap">
                                    @php
                                        // fallback: ambil dari chat session terakhir jika kolom pengaduan kosong
                                        $lat = $pengaduan->latitude ?: optional($pengaduan->latestChatSession)->latitude;
                                        $lng = $pengaduan->longitude ?: optional($pengaduan->latestChatSession)->longitude;
                                    @endphp

                                    @if($lat && $lng)
                                        <a  href="https://www.google.com/maps?q={{ $lat }},{{ $lng }}"
                                            target="_blank" rel="noopener"
                                            class="btn btn-sm btn-light border"
                                            title="Buka lokasi"
                                            aria-label="Buka lokasi di Maps">
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                        </a>
                                        {{-- kalau mau emoji saja, ganti <i ...> di atas dengan: 📍 --}}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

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
                                    <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-2">Belum ada pengaduan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h5 class="mb-0">Pengaduan per Kategori</h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Chat Aktif</h5>
                <a href="{{ route('chat.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @php
                    $active_chat_sessions = \App\Models\ChatSession::with('user')
                        ->where('status', 'aktif')
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp
                
                @if($active_chat_sessions->isEmpty())
                    <div class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="bi bi-chat-square text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Tidak ada chat aktif saat ini.</p>
                        </div>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($active_chat_sessions as $session)
                            <a href="{{ route('chat.show', $session->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $session->user->name }}</h6>
                                    <small class="text-muted">
                                        {{ $session->created_at->format('d/m/Y H:i') }}
                                        @if($session->pengaduan_id)
                                            - Pengaduan #{{ $session->pengaduan_id }}
                                        @endif
                                    </small>
                                </div>
                                @if($session->getUnreadMessagesCount('admin') > 0)
                                    <span class="badge bg-danger rounded-pill">
                                        {{ $session->getUnreadMessagesCount('admin') }} Baru
                                    </span>
                                @else
                                    <i class="bi bi-chevron-right text-muted"></i>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Ringkasan Pengguna</h5>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-primary">Lihat Data User</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3 text-center mb-3 mb-md-0">
                            <i class="bi bi-person-badge text-primary mb-3" style="font-size: 2rem;"></i>
                            <h5>Admin</h5>
                            <h3>{{ App\Models\User::where('role', 'admin')->count() }}</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 text-center">
                            <i class="bi bi-people text-success mb-3" style="font-size: 2rem;"></i>
                            <h5>Pasien</h5>
                            <h3>{{ App\Models\User::where('role', 'pasien')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Popup -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="pengaduanNotification" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary text-white">
            <i class="bi bi-bell me-2"></i>
            <strong class="me-auto">Notifikasi Baru</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <p id="notificationMessage">Ada pengaduan baru!</p>
            <small id="notificationTime" class="text-muted d-block mt-1"></small> <!-- Tambahan -->
            <div class="mt-2 pt-2 border-top">
                <a id="notificationLink" href="#" class="btn btn-primary btn-sm">Cek Detail</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kategoriData = @json($pengaduan_per_kategori);
        const labels = Object.keys(kategoriData);
        const values = Object.values(kategoriData);
        
        const ctx = document.getElementById('kategoriChart');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#2c9f74',
                        '#15be77',
                        '#36b9cc',
                        '#f6c23e',
                        '#e74a3b'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 15
                        }
                    },
                },
                cutout: '70%',
            },
        });

        const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            encrypted: true
        });

        const channel = pusher.subscribe('admin-notifications');
        channel.bind('App\\Events\\NewPengaduanNotification', function(data) {

            document.getElementById('notificationMessage').textContent = 
                `Ada pengaduan baru dari ${data.user_name} (Kategori: ${data.kategori})`;
        
            // tampilkan waktu human readable
            const timeEl = document.getElementById('notificationTime');
            if (timeEl) {
            timeEl.textContent = data.created_at_human;
            }

            document.getElementById('notificationLink').href = 
                `/pengaduan/${data.id}`;

            const toast = new bootstrap.Toast(document.getElementById('pengaduanNotification'));
            toast.show();

            const audio = new Audio('/notification.mp3');
            audio.play();
        });

        function updateUnreadCount() {
            fetch('{{ route("chat.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('unreadBadge');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('d-none');
                    } else {
                        badge.classList.add('d-none');
                    }
                });
        }

        updateUnreadCount();
        setInterval(updateUnreadCount, 30000);
    });
</script>
@endsection