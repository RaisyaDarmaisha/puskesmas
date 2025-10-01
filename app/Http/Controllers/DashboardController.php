<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\User;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $total_pengaduan = Pengaduan::count();
        $pending_pengaduan = Pengaduan::where('status', 'pending')->count();
        $process_pengaduan = Pengaduan::where('status', 'process')->count();
        $resolved_pengaduan = Pengaduan::where('status', 'resolved')->count();
        $total_users = User::where('role', 'pasien')->count();
        $latest_pengaduans = Pengaduan::with(['user', 'kategori', 'latestChatSession'])->latest()->take(5)->get();

        $active_chats = ChatSession::where('status', 'aktif')->count();

        $total_messages = ChatMessage::count();

        $unread_messages = ChatMessage::where('sender_type', 'user')
                            ->where('is_read', false)
                            ->count();
        
        $pengaduan_per_kategori = [];
        $kategoris = Kategori::all();
        foreach ($kategoris as $kategori) {
            $pengaduan_per_kategori[$kategori->nama] = Pengaduan::where('kategori_id', $kategori->id)->count();
        }

        return view('admin.dashboard', compact(
            'total_pengaduan', 
            'pending_pengaduan', 
            'process_pengaduan', 
            'resolved_pengaduan',
            'total_users',
            'latest_pengaduans',
            'pengaduan_per_kategori',
            'active_chats',
            'total_messages',
            'unread_messages'
        ));
    }

    public function pasienDashboard()
    {
        $user_id = auth()->id();
        $total_pengaduan = Pengaduan::where('user_id', $user_id)->count();
        $pending_pengaduan = Pengaduan::where('user_id', $user_id)->where('status', 'pending')->count();
        $process_pengaduan = Pengaduan::where('user_id', $user_id)->where('status', 'process')->count();
        $resolved_pengaduan = Pengaduan::where('user_id', $user_id)->where('status', 'resolved')->count();
        $latest_pengaduans = Pengaduan::with('kategori')
                                ->where('user_id', $user_id)
                                ->latest()
                                ->take(5)
                                ->get();

        return view('pasien.dashboard', compact(
            'total_pengaduan', 
            'pending_pengaduan', 
            'process_pengaduan', 
            'resolved_pengaduan',
            'latest_pengaduans'
        ));
    }
}