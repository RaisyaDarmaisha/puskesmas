

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2">Detail Kategori: <?php echo e($kategori->nama); ?></h1>
        <p class="text-muted"><?php echo e($kategori->deskripsi ?? 'Tidak ada deskripsi'); ?></p>
    </div>
    <a href="<?php echo e(route('kategori.index')); ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengaduan (<?php echo e($pengaduans->total()); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <?php if($pengaduans->isEmpty()): ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                </div>
                <h5>Tidak Ada Pengaduan</h5>
                <p class="text-muted">Belum ada pengaduan untuk kategori ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Isi Pengaduan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengaduan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($pengaduan->created_at->format('d/m/Y')); ?></td>
                            <td><?php echo e($pengaduan->user->name); ?></td>
                            <td><?php echo e(Str::limit($pengaduan->isi_keluhan, 50)); ?></td>
                            <td>
                                <?php if($pengaduan->status == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                                <?php elseif($pengaduan->status == 'process'): ?>
                                <span class="badge bg-info">Diproses</span>
                                <?php else: ?>
                                <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('pengaduan.show', $pengaduan)); ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="m-3">
                <?php echo e($pengaduans->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/kategori/show.blade.php ENDPATH**/ ?>