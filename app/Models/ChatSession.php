<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'pengaduan_id',
        'nama_pengadu',
        'tanggal_kunjungan',
        'isi_keluhan',
        'bukti_path',
        'status',
        'status_pengaduan',
        'latitude', 
        'longitude',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function getLokasiLabelAttribute(): string
    {
        if ($this->latitude && $this->longitude) {
            return $this->latitude . ', ' . $this->longitude;
        }
        return '-';
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function getUnreadMessagesCount($userType)
    {
        $senderType = $userType === 'admin' ? 'user' : ['admin', 'system'];
        
        return $this->messages()
            ->where('is_read', false)
            ->whereIn('sender_type', is_array($senderType) ? $senderType : [$senderType])
            ->count();
    }
}