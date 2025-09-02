<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $pengaduans = $user->pengaduans;

        if ($pengaduans->isNotEmpty()) {
            foreach ($pengaduans as $pengaduan) {
                if ($pengaduan->bukti) {
                    Storage::disk('public')->delete($pengaduan->bukti);
                }

                $pengaduan->delete();
            }
        }

        $user->chatSessions()->delete();

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User beserta semua pengaduannya berhasil dihapus!');
    }
}