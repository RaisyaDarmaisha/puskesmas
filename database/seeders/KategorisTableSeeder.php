<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategorisTableSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Pelayanan',
                'deskripsi' => 'Pengaduan terkait pelayanan di Puskesmas',
            ],
            [
                'nama' => 'Fasilitas',
                'deskripsi' => 'Pengaduan terkait fasilitas di Puskesmas',
            ],
            [
                'nama' => 'Administrasi',
                'deskripsi' => 'Pengaduan terkait administrasi di Puskesmas',
            ],
            [
                'nama' => 'Dokter/Perawat',
                'deskripsi' => 'Pengaduan terkait dokter atau perawat di Puskesmas',
            ],
            [
                'nama' => 'Lainnya',
                'deskripsi' => 'Pengaduan lainnya',
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}