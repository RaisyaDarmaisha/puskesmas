

<?php $__env->startSection('content'); ?>
<section class="pasien-hero bg-gradient-primary-to-secondary py-4 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h2 fw-bold mb-2">Selamat Datang, <?php echo e(auth()->user()->name); ?></h1>
                <p class="mb-0 opacity-75">Layanan Pengaduan Pasien UPT Puskesmas Kramatwatu</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4 border-0 rounded-3">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Tentang Layanan Pengaduan</h5>
                    <p>Selamat datang di Sistem Pengaduan UPT Puskesmas Kramatwatu. Layanan ini disediakan untuk memfasilitasi pasien dalam menyampaikan pengaduan, kritik, atau saran terkait pelayanan di Puskesmas Kramatwatu.</p>
                    
                    <h6 class="mt-4 fw-bold">Cara Menggunakan Layanan Pengaduan:</h6>
                    <div class="row g-3 mt-2 mb-3">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3">
                                <div class="mb-2 text-primary">
                                    <i class="bi bi-chat-square-text fs-1"></i>
                                </div>
                                <h6 class="mb-0">1. Buat Pengaduan</h6>
                                <p class="small text-muted mt-2">Klik tombol chat di pojok kanan bawah</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3">
                                <div class="mb-2 text-primary">
                                    <i class="bi bi-list-check fs-1"></i>
                                </div>
                                <h6 class="mb-0">2. Isi Detail</h6>
                                <p class="small text-muted mt-2">Jelaskan keluhan dengan lengkap</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3">
                                <div class="mb-2 text-primary">
                                    <i class="bi bi-clock-history fs-1"></i>
                                </div>
                                <h6 class="mb-0">3. Tunggu Respon</h6>
                                <p class="small text-muted mt-2">Admin akan menindaklanjuti</p>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="fw-bold">Jam Operasional Admin:</h6>
                    <p class="mb-0"><i class="bi bi-clock me-2 text-primary"></i>Senin - Jumat: 08:00 - 16:00 WIB</p>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                    <h5 class="mb-0 fw-bold">Riwayat Pengaduan</h5>
                    <a href="<?php echo e(route('pengaduan.index')); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-list me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if($latest_pengaduans->isEmpty()): ?>
                        <div class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-chat-square-text text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Belum ada pengaduan.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $latest_pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengaduan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('pengaduan.show', $pengaduan)); ?>" class="list-group-item list-group-item-action border-0 border-bottom p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="d-flex align-items-center mb-1">
                                                <span class="badge rounded-pill bg-light text-dark me-2">
                                                    <i class="bi bi-tag-fill me-1"></i><?php echo e($pengaduan->kategori->nama); ?>

                                                </span>
                                                <small class="text-muted"><?php echo e($pengaduan->created_at->format('d M Y, H:i')); ?></small>
                                            </div>
                                            <p class="mb-1"><?php echo e(Str::limit($pengaduan->isi_keluhan, 100)); ?></p>
                                        </div>
                                        <span class="badge rounded-pill <?php echo e($pengaduan->status == 'pending' ? 'bg-warning' : ($pengaduan->status == 'process' ? 'bg-info' : 'bg-success')); ?> px-3 py-2">
                                            <?php echo e($pengaduan->status == 'pending' ? 'Pending' : ($pengaduan->status == 'process' ? 'Diproses' : 'Selesai')); ?>

                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm mb-4 border-0 rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">Statistik Pengaduan</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="bg-light rounded-3 p-3 h-100">
                                <h3 class="text-primary mb-1"><?php echo e($total_pengaduan); ?></h3>
                                <p class="mb-0 small">Total</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-light rounded-3 p-3 h-100">
                                <h3 class="text-info mb-1"><?php echo e($process_pengaduan); ?></h3>
                                <p class="mb-0 small">Diproses</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-light rounded-3 p-3 h-100">
                                <h3 class="text-success mb-1"><?php echo e($resolved_pengaduan); ?></h3>
                                <p class="mb-0 small">Selesai</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4 border-0 rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">Riwayat Chat</h5>
                </div>
                <div class="card-body p-0">
                    <?php
                        $chat_sessions = \App\Models\ChatSession::where('user_id', auth()->id())
                            ->where('status', 'aktif')
                            ->latest()
                            ->take(3)
                            ->get();
                    ?>
                    
                    <?php if($chat_sessions->isEmpty()): ?>
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="bi bi-chat-dots text-muted fs-1"></i>
                            </div>
                            <p class="text-muted mb-3">Belum ada riwayat chat.</p>
                            <a href="<?php echo e(route('chat.session.create')); ?>" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-chat-dots-fill me-2"></i>Mulai Chat
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $chat_sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('chat.show', $session->id)); ?>" class="list-group-item list-group-item-action border-0 border-bottom p-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle text-white p-2 me-2">
                                                <i class="bi bi-chat-dots-fill"></i>
                                            </div>
                                            <p class="mb-0">Sesi Chat #<?php echo e($session->id); ?></p>
                                        </div>
                                        <small class="text-muted ms-4 ps-2"><?php echo e($session->created_at->format('d M Y, H:i')); ?></small>
                                    </div>
                                    <?php if($session->getUnreadMessagesCount('user') > 0): ?>
                                        <span class="badge bg-danger rounded-pill">
                                            <?php echo e($session->getUnreadMessagesCount('user')); ?>

                                        </span>
                                    <?php else: ?>
                                        <i class="bi bi-chevron-right"></i>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="p-3 text-center">
                            <a href="<?php echo e(route('chat.index')); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-list me-1"></i>Lihat Semua Chat
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">Informasi Kontak</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex">
                            <div class="me-3 text-primary">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </div>
                            <div>
                                Jln Raya Serang - Cilegon Km 8, Kramatwatu, Desa Kramatwatu, Kecamatan Kramatwatu, Kabupaten Serang, Banten
                            </div>
                        </li>
                        <li class="mb-3 d-flex">
                            <div class="me-3 text-primary">
                                <i class="bi bi-telephone-fill fs-5"></i>
                            </div>
                            <div>(0254) 123456</div>
                        </li>
                        <li class="mb-3 d-flex">
                            <div class="me-3 text-primary">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </div>
                            <div>info@puskesmaskramatwatu.go.id</div>
                        </li>
                        <li class="d-flex">
                            <div class="me-3 text-primary">
                                <i class="bi bi-clock-fill fs-5"></i>
                            </div>
                            <div>Senin - Jumat: 08:00 - 16:00 WIB</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/pasien/dashboard.blade.php ENDPATH**/ ?>