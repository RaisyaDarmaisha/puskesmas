<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('kategori_id')->nullable()->constrained();
            $table->foreignId('pengaduan_id')->nullable()->constrained();
            $table->string('nama_pengadu')->nullable();
            $table->date('tanggal_kunjungan')->nullable();
            $table->text('isi_keluhan')->nullable();
            $table->string('bukti_path')->nullable();
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->string('status_pengaduan')->default('kategori'); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_sessions');
    }
};