<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function store(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'isi_response' => 'required|string',
        ]);

        if ($pengaduan->status === 'pending') {
            return redirect()->back()->with('error', 'Status pengaduan harus diubah ke "Diproses" terlebih dahulu sebelum mengirim respon.');
        }

        if ($pengaduan->status === 'resolved') {
            return redirect()->back()->with('error', 'Pengaduan ini sudah selesai. Tidak dapat menambahkan respon baru.');
        }

        Response::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => auth()->id(),
            'isi_response' => $request->isi_response,
        ]);

        return redirect()->back()->with('success', 'Respon berhasil ditambahkan!');
    }
}