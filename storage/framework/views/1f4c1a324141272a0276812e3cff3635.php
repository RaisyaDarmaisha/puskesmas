

<?php $__env->startSection('content'); ?>
<?php if(auth()->user()->isPasien()): ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Riwayat Pengaduan Saya</h1>
        
    </div>
    
    <?php if($pengaduans->isEmpty()): ?>
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-chat-square-text display-1 text-muted mb-3"></i>
                <h4 class="card-title">Belum Ada Riwayat Pengaduan</h4>
                <p class="text-muted mb-4">Anda belum membuat pengaduan apapun. Silakan gunakan fitur Chat untuk menyampaikan pengaduan atau masukan Anda.</p>
                
                <a href="<?php echo e(route('chat.index')); ?>" class="btn btn-primary px-4">
                    <i class="bi bi-chat-dots-fill me-2"></i> Buka Chat
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php $__currentLoopData = $pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengaduan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col">
                <div class="card h-100 shadow-sm pengaduan-card-item">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-primary fw-semibold"><?php echo e($pengaduan->kategori->nama); ?></h6>
                        <span class="badge rounded-pill 
                            <?php if($pengaduan->status == 'pending'): ?> bg-warning text-dark
                            <?php elseif($pengaduan->status == 'process'): ?> bg-info text-dark
                            <?php else: ?> bg-success
                            <?php endif; ?>">
                            <?php echo e(ucfirst($pengaduan->status)); ?>

                        </span>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo e(Str::limit($pengaduan->isi_keluhan, 150)); ?></p>
                        <?php if($pengaduan->bukti): ?>
                        <small class="text-muted d-block mb-2"><i class="bi bi-paperclip"></i> Ada lampiran bukti</small>
                        <?php endif; ?>
                         <?php if($pengaduan->tanggal_kunjungan): ?>
                        <small class="text-muted d-block mb-2"><i class="bi bi-calendar-event"></i> Tanggal Kunjungan: <?php echo e(\Carbon\Carbon::parse($pengaduan->tanggal_kunjungan)->format('d M Y')); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <small class="text-muted"><?php echo e($pengaduan->created_at->format('d M Y, H:i')); ?></small>
                        <a href="<?php echo e(route('pengaduan.show', $pengaduan)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye-fill me-1"></i> Detail Pengaduan
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-4 d-flex justify-content-center">
            <?php echo e($pengaduans->links()); ?>

        </div>
    <?php endif; ?>

<style>
.pengaduan-card-item {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.pengaduan-card-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
</style>

<?php else: ?> 
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Daftar Pengaduan</h1>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-funnel me-1"></i> Filter Status
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <li><a class="dropdown-item" href="<?php echo e(route('pengaduan.index')); ?>">Semua</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('pengaduan.index', ['status' => 'pending'])); ?>">Pending</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('pengaduan.index', ['status' => 'process'])); ?>">Diproses</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('pengaduan.index', ['status' => 'resolved'])); ?>">Selesai</a></li>
                </ul>
            </div>
            <form class="d-none d-md-flex" method="GET" action="<?php echo e(route('pengaduan.index')); ?>">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari pengaduan..." name="search" value="<?php echo e(request('search')); ?>">
                    <?php if(request('status')): ?>
                        <input type="hidden" name="status" value="<?php echo e(request('status')); ?>">
                    <?php endif; ?>
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if($pengaduans->isEmpty()): ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Tidak Ada Pengaduan</h5>
                    <p class="text-muted">Tidak ada pengaduan yang ditemukan.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengaduan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                
                                <td><?php echo e($loop->iteration + $pengaduans->firstItem() - 1); ?></td>

                                
                                <td><?php echo e($pengaduan->created_at->format('d/m/Y')); ?></td>

                                
                                <td><?php echo e($pengaduan->user->name ?? ($pengaduan->chatSessions->first()->nama_pengadu ?? 'N/A')); ?></td>

                                
                                <td><?php echo e($pengaduan->kategori->nama); ?></td>

                                <td class="text-center">
                                    <?php
                                        // pakai koordinat dari pengaduan; kalau kosong, fallback ke chat session terakhir
                                        $lat = $pengaduan->latitude ?: optional($pengaduan->latestChatSession)->latitude;
                                        $lng = $pengaduan->longitude ?: optional($pengaduan->latestChatSession)->longitude;
                                    ?>

                                    <?php if($lat && $lng): ?>
                                        <a  href="https://www.google.com/maps?q=<?php echo e($lat); ?>,<?php echo e($lng); ?>"
                                            target="_blank" rel="noopener"
                                            class="btn btn-sm btn-light border"
                                            title="Buka lokasi">
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                        </a>
                                        
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                
                                <td>
                                    <?php if($pengaduan->status == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif($pengaduan->status == 'process'): ?>
                                        <span class="badge bg-info text-dark">Diproses</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif; ?>
                                </td>

                                
                                <td>
                                    <a href="<?php echo e(route('pengaduan.show', $pengaduan)); ?>" class="btn btn-sm btn-primary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?php echo e($pengaduans->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/pengaduan/index.blade.php ENDPATH**/ ?>