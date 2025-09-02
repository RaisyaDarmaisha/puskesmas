<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $status = request('status');
            $search = request('search');
            
            $query = Pengaduan::with(['user', 'kategori'])->latest();
            
            if ($status) {
                $query->where('status', $status);
            }
            
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('isi_keluhan', 'like', "%{$search}%")
                      ->orWhereHas('user', function($qu) use ($search) {
                          $qu->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('kategori', function($qu) use ($search) {
                          $qu->where('nama', 'like', "%{$search}%");
                      });
                });
            }
            
            $pengaduans = $query->paginate(10);
            return view('pengaduan.index', compact('pengaduans'));
        } else {
            $pengaduans = Pengaduan::with('kategori')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->paginate(10);
            return view('pengaduan.index', compact('pengaduans'));
        }
    }

    public function show(Pengaduan $pengaduan)
    {
        if (auth()->user()->isPasien() && $pengaduan->user_id !== auth()->id()) {
            abort(403, 'Tindakan tidak diizinkan.');
        }

        $pengaduan->load(['user', 'kategori', 'responses.user']);
        
        return view('pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:pending,process,resolved',
        ]);

        $pengaduan->update([
            'status' => $request->status,
        ]);

        if ($request->status == 'resolved') {
            $chatSession = $pengaduan->chatSessions()->first();
            
            if ($chatSession) {
                $message = \App\Models\ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Pengaduan Anda dengan nomor #{$pengaduan->id} telah SELESAI ditangani. Terima kasih telah menggunakan layanan kami. Mohon isi survey berikut sebagai feedback untuk penggunaan website kami <a href='https://docs.google.com/forms/d/e/1FAIpQLScDex1tnt9tAhhuqrVzUVnSg2BSSmfi8gQkRGypbQtmH_SQTw/viewform?usp=header' target='_blank'>Klik di sini untuk isi feedback</a>",
                    'is_read' => false
                ]);

                event(new \App\Events\NewChatMessage($message));
            }
        }

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui!');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        if (auth()->user()->isPasien() && $pengaduan->user_id !== auth()->id()) {
            abort(403, 'Tindakan tidak diizinkan.');
        }

        if ($pengaduan->bukti) {
            Storage::disk('public')->delete($pengaduan->bukti);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dihapus!');
    }
}