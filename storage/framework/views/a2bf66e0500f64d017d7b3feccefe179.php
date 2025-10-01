

<?php $__env->startSection('content'); ?>
<?php if(auth()->user()->isPasien()): ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Riwayat Chat</h1>
        <a href="<?php echo e(route('chat.session.create')); ?>" class="btn btn-primary">
            <i class="bi bi-chat-fill me-2"></i> Chat Baru
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if($chatSessions->isEmpty()): ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-chat-text text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Belum Ada Riwayat Chat</h5>
                    <p class="text-muted mb-4">Anda belum memulai percakapan.</p>
                    <a href="<?php echo e(route('chat.session.create')); ?>" class="btn btn-primary px-4">
                        <i class="bi bi-chat-fill me-2"></i> Mulai Chat
                    </a>
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php $__currentLoopData = $chatSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('chat.show', $session->id)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center">
                                    <div class="chat-icon rounded-circle bg-primary text-white p-2 me-2">
                                        <i class="bi bi-chat-text"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Sesi Chat #<?php echo e($session->id); ?></h6>
                                        <small class="text-muted">
                                            <?php echo e($session->created_at->format('d M Y, H:i')); ?>

                                            <?php if($session->pengaduan_id): ?>
                                                - Pengaduan #<?php echo e($session->pengaduan_id); ?>

                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                <?php if($session->getUnreadMessagesCount('user') > 0): ?>
                                    <span class="badge bg-danger rounded-pill ms-2">
                                        <?php echo e($session->getUnreadMessagesCount('user')); ?> Pesan Baru
                                    </span>
                                <?php endif; ?>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <h1 class="h2">Daftar Chat</h1>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if($chatSessions->isEmpty()): ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-chat-text text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Tidak Ada Chat</h5>
                    <p class="text-muted">Belum ada chat yang perlu direspon.</p>
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php $__currentLoopData = $chatSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('chat.show', $session->id)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center">
                                    <div class="chat-icon rounded-circle <?php echo e($session->getUnreadMessagesCount('admin') > 0 ? 'bg-danger' : 'bg-primary'); ?> text-white p-2 me-2">
                                        <i class="bi bi-chat-text"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?php echo e($session->user->name); ?></h6>
                                        <small class="text-muted">
                                            <?php echo e($session->created_at->format('d M Y, H:i')); ?>

                                            <?php if($session->pengaduan_id): ?>
                                                - Pengaduan #<?php echo e($session->pengaduan_id); ?>

                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                <?php if($session->getUnreadMessagesCount('admin') > 0): ?>
                                    <span class="badge bg-danger rounded-pill ms-2">
                                        <?php echo e($session->getUnreadMessagesCount('admin')); ?> Pesan Baru
                                    </span>
                                <?php endif; ?>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/chat/index.blade.php ENDPATH**/ ?>