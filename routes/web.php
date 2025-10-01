<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ChatbotController;
use App\Models\Pengaduan;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/chat/session/{session}/location', [\App\Http\Controllers\ChatbotController::class, 'saveLocation'])
        ->name('chat.session.save-location');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::resource('kategori', KategoriController::class)->except(['edit', 'update']);
    });

    Route::middleware('pasien')->group(function () {
        Route::get('/pasien/dashboard', [DashboardController::class, 'pasienDashboard'])->name('pasien.dashboard');
    });

    // Pengaduan routes
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');
    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
    
    // Response routes
    Route::post('/pengaduan/{pengaduan}/response', [ResponseController::class, 'store'])->name('response.store');
    
    // Chat routes
    Route::get('/chat', [ChatbotController::class, 'index'])->name('chat.index');
    Route::get('/chat/session/create', [ChatbotController::class, 'createSession'])->name('chat.session.create');
    Route::get('/chat/{session}', [ChatbotController::class, 'show'])->name('chat.show');
    Route::post('/chat/{session}/send', [ChatbotController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/{session}/mark-read', [ChatbotController::class, 'markAsRead'])->name('chat.mark-read');
    Route::get('/chat/unread-count', [ChatbotController::class, 'getUnreadCount'])->name('chat.unread-count');
});

// Broadcast routes
Broadcast::channel('chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('admin-notifications', function ($user) {
    return $user->isAdmin();
});