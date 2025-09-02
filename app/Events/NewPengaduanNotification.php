<?php

namespace App\Events;

use App\Models\Pengaduan;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; 
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewPengaduanNotification implements ShouldBroadcastNow 
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Pengaduan $pengaduan;
    public string $userName;
    public string $kategoriNama;

    /**
     * Create a new event instance.
     */
    public function __construct(Pengaduan $pengaduan)
    {
        $this->pengaduan = $pengaduan->loadMissing(['user', 'kategori']);
        $this->userName = $this->pengaduan->user ? $this->pengaduan->user->name : ($this->pengaduan->chatSessions->first()->nama_pengadu ?? 'Seorang pasien');
        $this->kategoriNama = $this->pengaduan->kategori ? $this->pengaduan->kategori->nama : 'Tidak ada kategori';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('admin-notifications'),
        ];
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->pengaduan->id,
            'user_name' => $this->userName,
            'kategori' => $this->kategoriNama,
            'isi_keluhan' => \Illuminate\Support\Str::limit($this->pengaduan->isi_keluhan, 50),
            'created_at_human' => $this->pengaduan->created_at->diffForHumansNice(),
            'url' => route('pengaduan.show', $this->pengaduan->id),
        ];
    }
}