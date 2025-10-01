<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'isi_keluhan',
        'status',
        'bukti',
        'tanggal_kunjungan',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude'          => 'float',
        'longitude'         => 'float',
        'tanggal_kunjungan' => 'date:Y-m-d',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    public function chatSessions()
    {
        return $this->hasMany(ChatSession::class);
    }

    public function latestChatSession()
    {
        return $this->hasOne(ChatSession::class)->latestOfMany();
    }

    public function getBuktiUrlAttribute()
    {
        return $this->bukti ? \Storage::url($this->bukti) : null;
    }
}
