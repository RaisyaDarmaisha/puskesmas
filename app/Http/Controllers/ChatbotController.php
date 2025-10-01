<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\User;
use App\Events\NewChatMessage;
use App\Events\NewPengaduanNotification;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ChatbotController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $chatSessions = [];

        if ($user) {
            if ($user->isPasien()) {
                $chatSessions = ChatSession::where('user_id', $user->id)->latest()->get();
            } elseif ($user->isAdmin()) {
                $chatSessions = ChatSession::with('user')->latest()->get();
            }
        }

        $kategoris = Kategori::all();
        return view('chat.index', compact('chatSessions', 'kategoris'));
    }

    public function show($sessionId)
    {
        $user = Auth::user();
        $chatSession = ChatSession::findOrFail($sessionId);

        if ($user->isPasien() && $chatSession->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $messages = ChatMessage::where('chat_session_id', $sessionId)->orderBy('created_at')->get();
        $kategoris = Kategori::all();

        return view('chat.show', compact('chatSession', 'messages', 'kategoris'));
    }

    public function createSession()
    {
        $user = Auth::user();
        $chatSession = ChatSession::create([
            'user_id' => $user->id,
            'status' => 'aktif'
        ]);

        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'sender_type' => 'system',
            'message' => 'Selamat datang di Layanan Pengaduan Puskesmas Kramatwatu! Silakan pilih kategori pengaduan Anda di bawah ini:',
            'is_read' => false
        ]);

        $categories = Kategori::all();
        $categoryOptions = "Kategori:\n";
        foreach ($categories as $index => $category) {
            $categoryOptions .= ($index + 1) . ". " . $category->nama . "\n";
        }

        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'sender_type' => 'system',
            'message' => $categoryOptions,
            'is_read' => false
        ]);

        return redirect()->route('chat.show', $chatSession->id);
    }

    public function sendMessage(Request $request, $sessionId)
    {
        $user = Auth::user();
        $chatSession = ChatSession::findOrFail($sessionId);

        if ($user->isPasien() && $chatSession->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }
        // ⛔️ ADD THIS: Wajib punya lokasi sebelum lanjut
        if (empty($chatSession->latitude) || empty($chatSession->longitude)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Izinkan akses lokasi untuk melanjutkan pengaduan.'
                ], 403);
            }
            return back()->withErrors([
                'message' => 'Izinkan akses lokasi untuk melanjutkan pengaduan.'
            ]);
        }

        $messageText = $request->input('message');
        $fileUploaded = $request->hasFile('bukti') && $request->file('bukti')->isValid();
        $createdMessageModel = null;

    // 🔹 Jika ada file → langsung simpan, teks opsional
        if ($fileUploaded) {
            $buktiPath = $request->file('bukti')->store('bukti_pengaduan', 'public');
            $chatMessageContent = !empty(trim((string)$messageText))
                ? trim((string)$messageText)
                : '';
        
            $createdMessageModel = ChatMessage::create([
                'chat_session_id' => $sessionId,
                'sender_type' => $user->isPasien() ? 'user' : 'admin',
                'message' => $chatMessageContent,
                'attachment' => $buktiPath,
                'is_read' => false
            ]);
        } 
        // 🔹 Jika tidak ada file
        elseif (!empty(trim((string)$messageText))) {
            $msg = strtolower(trim((string)$messageText));

            if ($chatSession->status_pengaduan === 'bukti') {
                // Step bukti tanpa file → harus ketik "lanjut"
                if ($msg === 'lanjut') {
                    $createdMessageModel = ChatMessage::create([
                        'chat_session_id' => $sessionId,
                        'sender_type' => $user->isPasien() ? 'user' : 'admin',
                        'message' => 'Lanjut',
                        'is_read' => false
                ]);
            } else {
                return back()->withErrors([
                    'message' => 'Jika tidak ada bukti, ketik "Lanjut".'
                ])->withInput();
            }
        } else {
            // Step lain → bebas teks
            $createdMessageModel = ChatMessage::create([
                'chat_session_id' => $sessionId,
                'sender_type' => $user->isPasien() ? 'user' : 'admin',
                'message' => trim((string)$messageText),
                'is_read' => false
            ]);
        }
    } 
    else {
        return back()->withErrors([
            'message' => 'Pesan atau unggahan file tidak boleh kosong.'
        ])->withInput();
    }

    // 🔹 Lanjut ke chatbot / event
    if ($createdMessageModel) {
        if ($user->isPasien()) {
            $this->processChatbotResponse($chatSession, $createdMessageModel);
        } elseif ($user->isAdmin()) {
            ChatMessage::where('chat_session_id', $sessionId)
                ->where('sender_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);

            event(new NewChatMessage($createdMessageModel));
        }
    }

    return back();
}

    private function processChatbotResponse(ChatSession $chatSession, ChatMessage $userMessage)
    {
        $messages = ChatMessage::where('chat_session_id', $chatSession->id)->orderBy('created_at')->get();
        $pengaduanStatus = $chatSession->status_pengaduan ?? 'kategori';

        if ($pengaduanStatus == 'kategori') {
            $userInput = trim($userMessage->message);
            if (is_numeric($userInput)) {
                $kategoriIndex = (int)$userInput - 1;
                $kategori = Kategori::skip($kategoriIndex)->first();
            } else {
                $kategori = Kategori::where('nama', 'like', '%' . $userInput . '%')->first();
            }
            if ($kategori) {
                $chatSession->kategori_id = $kategori->id;
                $chatSession->status_pengaduan = 'nama';
                $chatSession->save();
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Anda memilih kategori: {$kategori->nama}. Silakan masukkan nama lengkap Anda:",
                    'is_read' => false
                ]);
            } else {
                ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Maaf, kategori tidak ditemukan. Silakan pilih kategori yang tersedia:",
                    'is_read' => false
                ]);
                $categories = Kategori::all();
                $categoryOptions = "Kategori:\n";
                foreach ($categories as $index => $category) {
                    $categoryOptions .= ($index + 1) . ". " . $category->nama . "\n";
                }
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => $categoryOptions,
                    'is_read' => false
                ]);
            }
        } elseif ($pengaduanStatus == 'nama') {
            $nama = trim($userMessage->message);
            $chatSession->nama_pengadu = $nama;
            $chatSession->status_pengaduan = 'tanggal';
            $chatSession->save();
            return ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'sender_type' => 'system',
                'message' => "Terima kasih {$nama}. Mohon informasikan tanggal kunjungan Anda ke Puskesmas (format: DD-MM-YYYY)",
                'is_read' => false
            ]);
        } elseif ($pengaduanStatus == 'tanggal') {
            try {
                $tanggal = Carbon::createFromFormat('d-m-Y', trim($userMessage->message))->format('Y-m-d');
                $chatSession->tanggal_kunjungan = $tanggal;
                $chatSession->status_pengaduan = 'bukti';
                $chatSession->save();
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Tanggal kunjungan Anda telah dicatat. Silakan unggah bukti (foto/dokumen) jika ada, atau ketik 'Lanjut' jika tidak ada:",
                    'is_read' => false
                ]);
            } catch (\Exception $e) {
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Format tanggal tidak valid. Gunakan format DD-MM-YYYY (contoh: 21-05-2025):",
                    'is_read' => false
                ]);
            }
        } elseif ($pengaduanStatus == 'bukti') {
            if (strtolower(trim($userMessage->message)) == 'lanjut') {
                $chatSession->status_pengaduan = 'keluhan';
                $chatSession->save();
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Silakan jelaskan keluhan Anda secara detail:",
                    'is_read' => false
                ]);
            }
            if ($userMessage->attachment) {
                $chatSession->bukti_path = $userMessage->attachment;
                $chatSession->status_pengaduan = 'keluhan';
                $chatSession->save();
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Bukti telah diterima. Silakan jelaskan keluhan Anda secara detail:",
                    'is_read' => false
                ]);
            } else {
                return ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'system',
                    'message' => "Silakan unggah bukti (foto/dokumen) atau ketik 'Lanjut' jika tidak ada:",
                    'is_read' => false
                ]);
            }
        } elseif ($pengaduanStatus == 'keluhan') {
            $keluhan = trim($userMessage->message);
            $chatSession->isi_keluhan = $keluhan;
            $chatSession->status_pengaduan = 'selesai';
            $chatSession->save();
            $pengaduan = Pengaduan::create([
                'user_id' => $chatSession->user_id,
                'kategori_id' => $chatSession->kategori_id,
                'isi_keluhan' => $keluhan,
                'status' => 'pending',
                'bukti' => $chatSession->bukti_path,
                'tanggal_kunjungan' => $chatSession->tanggal_kunjungan,
                'latitude'  => $chatSession->latitude, 
                'longitude' => $chatSession->longitude,  
            ]);
            $chatSession->pengaduan_id = $pengaduan->id;
            $chatSession->save();
            event(new NewPengaduanNotification($pengaduan));
            ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'sender_type' => 'system',
                'message' => "Terima kasih, keluhan Anda telah kami terima dan akan segera ditindaklanjuti oleh admin. Nomor pengaduan Anda: #{$pengaduan->id}",
                'is_read' => false
            ]);
            return ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'sender_type' => 'system',
                'message' => "Admin kami akan merespon pada jam operasional (Senin-Jumat, 08:00-16:00). Anda dapat terus menggunakan chat ini untuk komunikasi lebih lanjut.",
                'is_read' => false
            ]);
        }
    }

    public function markAsRead($sessionId)
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            ChatMessage::where('chat_session_id', $sessionId)->where('sender_type', 'user')->where('is_read', false)->update(['is_read' => true]);
        } else {
            ChatMessage::where('chat_session_id', $sessionId)->where('sender_type', '!=', 'user')->where('is_read', false)->update(['is_read' => true]);
        }
        return response()->json(['success' => true]);
    }

    public function getUnreadCount()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $count = ChatMessage::whereHas('chatSession', function($query) {
                $query->where('status', 'aktif');
            })->where('sender_type', 'user')->where('is_read', false)->count();
        } else {
            $count = ChatMessage::whereHas('chatSession', function($query) use ($user) {
                $query->where('user_id', $user->id)->where('status', 'aktif');
            })->where('sender_type', '!=', 'user')->where('is_read', false)->count();
        }
        return response()->json(['count' => $count]);
    }

    public function saveLocation(Request $request, ChatSession $session)
    {
        // pastikan hanya pemilik sesi atau admin
        if (auth()->id() !== $session->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'latitude'  => ['required','numeric','between:-90,90'],
            'longitude' => ['required','numeric','between:-180,180'],
        ]);

        $session->update([
            'latitude' => round($validated['latitude'], 7),
            'longitude' => round($validated['longitude'], 7),
        ]);

        return response()->json(['ok' => true]);
    }
}
