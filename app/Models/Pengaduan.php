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
}