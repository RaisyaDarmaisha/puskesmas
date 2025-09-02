@extends('layouts.app')

@section('content')
@if(auth()->user()->isPasien())
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Riwayat Chat</h1>
        <a href="{{ route('chat.session.create') }}" class="btn btn-primary">
            <i class="bi bi-chat-fill me-2"></i> Chat Baru
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if($chatSessions->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-chat-text text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Belum Ada Riwayat Chat</h5>
                    <p class="text-muted mb-4">Anda belum memulai percakapan.</p>
                    <a href="{{ route('chat.session.create') }}" class="btn btn-primary px-4">
                        <i class="bi bi-chat-fill me-2"></i> Mulai Chat
                    </a>
                </div>
            @else
                <div class="list-group">
                    @foreach($chatSessions as $session)
                        <a href="{{ route('chat.show', $session->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center">
                                    <div class="chat-icon rounded-circle bg-primary text-white p-2 me-2">
                                        <i class="bi bi-chat-text"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Sesi Chat #{{ $session->id }}</h6>
                                        <small class="text-muted">
                                            {{ $session->created_at->format('d M Y, H:i') }}
                                            @if($session->pengaduan_id)
                                                - Pengaduan #{{ $session->pengaduan_id }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                                @if($session->getUnreadMessagesCount('user') > 0)
                                    <span class="badge bg-danger rounded-pill ms-2">
                                        {{ $session->getUnreadMessagesCount('user') }} Pesan Baru
                                    </span>
                                @endif
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@else
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Daftar Chat</h1>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if($chatSessions->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-chat-text text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Tidak Ada Chat</h5>
                    <p class="text-muted">Belum ada chat yang perlu direspon.</p>
                </div>
            @else
                <div class="list-group">
                    @foreach($chatSessions as $session)
                        <a href="{{ route('chat.show', $session->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center">
                                    <div class="chat-icon rounded-circle {{ $session->getUnreadMessagesCount('admin') > 0 ? 'bg-danger' : 'bg-primary' }} text-white p-2 me-2">
                                        <i class="bi bi-chat-text"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $session->user->name }}</h6>
                                        <small class="text-muted">
                                            {{ $session->created_at->format('d M Y, H:i') }}
                                            @if($session->pengaduan_id)
                                                - Pengaduan #{{ $session->pengaduan_id }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                                @if($session->getUnreadMessagesCount('admin') > 0)
                                    <span class="badge bg-danger rounded-pill ms-2">
                                        {{ $session->getUnreadMessagesCount('admin') }} Pesan Baru
                                    </span>
                                @endif
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif
@endsection