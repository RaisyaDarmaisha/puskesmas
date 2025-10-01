

<?php $__env->startSection('content'); ?>
<?php
  $locked = empty($chatSession->latitude) || empty($chatSession->longitude);
?>

<div class="chat-page-container-v2">
    <div class="chat-header-v2 fixed-top">
        <div class="container-fluid h-100">
            <div class="d-flex justify-content-between align-items-center h-100">
                <a href="<?php echo e(route('chat.index')); ?>" class="btn btn-icon-v2" title="Kembali ke Daftar Chat">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div class="chat-title-info-v2 text-center">
                    <h5 class="mb-0 fw-bold">
                        <?php if(auth()->user()->isAdmin()): ?>
                            <?php echo e($chatSession->user->name); ?>

                        <?php else: ?>
                            Layanan Pengaduan Puskesmas
                        <?php endif; ?>
                    </h5>
                    <?php if($chatSession->pengaduan_id): ?>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Pengaduan #<?php echo e($chatSession->pengaduan_id); ?></small>
                    <?php endif; ?>
                </div>
                <?php if($chatSession->pengaduan_id && (auth()->user()->isAdmin() || (auth()->user()->isPasien() && $chatSession->user_id == auth()->id() ))): ?>
                    <a href="<?php echo e(route('pengaduan.show', $chatSession->pengaduan_id)); ?>" class="btn btn-icon-v2" title="Lihat Detail Pengaduan">
                        <i class="bi bi-file-earmark-text"></i>
                    </a>
                <?php else: ?>
                    <div style="width: 40px;"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <?php if(!empty($chatSession->latitude) && !empty($chatSession->longitude)): ?>
        <div id="mini-map" style="height: 220px;" class="mt-2 mx-3 rounded border"></div>
    <?php endif; ?>

    <div class="chat-content-area-v2">
        <div class="chat-container-v2" id="chatContainer">
            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isCurrentUserSender = false;
                    $wrapperClass = 'received'; // Default untuk received atau system
                    $bubbleClass = '';

                    if ($message->sender_type === 'user') {
                        if (auth()->id() == $chatSession->user_id) { // Pesan dari pasien ini (dirinya sendiri jika pasien, atau pasien yg dichat jika admin)
                           $isCurrentUserSender = (auth()->id() == $message->user_id_pengirim_sebenarnya); // Anda perlu user_id_pengirim_sebenarnya di tabel chat_messages
                           // Atau cara sederhana jika pasien hanya bisa chat dengan admin/sistem
                           $isCurrentUserSender = auth()->user()->isPasien();
                        }
                    } elseif ($message->sender_type === 'admin') {
                        $isCurrentUserSender = auth()->user()->isAdmin();
                    }
                    
                    // Override untuk tampilan yang konsisten berdasarkan pengirim aktual
                    // Asumsikan ChatMessage memiliki kolom user_id yang berisi ID pengirim sebenarnya (pasien atau admin)
                    if (isset($message->user_id) && $message->user_id == auth()->id()) {
                        $isCurrentUserSender = true;
                    } elseif ($message->sender_type !== 'system' && isset($message->user_id) && $message->user_id != auth()->id()){
                         $isCurrentUserSender = false;
                    }


                    if ($isCurrentUserSender) {
                        $wrapperClass = 'sent';
                        $bubbleClass = 'chat-message-sent-v2';
                    } elseif ($message->sender_type === 'system') {
                        $wrapperClass = 'received'; // Agar align left
                        $bubbleClass = 'chat-message-system-v2'; // Style khusus untuk bubble sistem
                    } else {
                        $wrapperClass = 'received';
                        $bubbleClass = 'chat-message-received-v2';
                    }
                ?>
                <div class="chat-message-wrapper-v2 <?php echo e($wrapperClass); ?>">
                    <div class="chat-message-bubble-v2 <?php echo e($bubbleClass); ?>">
                        <?php if($message->sender_type === 'system'): ?>
                        <?php elseif(!$isCurrentUserSender && $message->sender_type !== 'system'): ?>
                            <div class="message-sender-name-v2">
                                <?php echo e($message->sender_type === 'admin' ? 'Admin Puskesmas' : ($chatSession->user->name ?? 'Pasien')); ?>

                            </div>
                        <?php endif; ?>
    <?php if($message->attachment): ?>
    <div class="message-attachment-v2 mb-2">
        <?php $attachmentExtension = strtolower(pathinfo($message->attachment, PATHINFO_EXTENSION)); ?>
        <?php if(in_array($attachmentExtension, ['jpg', 'jpeg', 'png', 'gif'])): ?>
            <a href="<?php echo e($message->attachment_url); ?>" data-bs-toggle="modal" data-bs-target="#attachmentModal-<?php echo e($message->id); ?>">
                <img src="<?php echo e($message->attachment_url); ?>" alt="Lampiran" 
                     class="img-fluid rounded" 
                     style="max-width: 220px; max-height:220px; cursor:pointer; border: 1px solid #eee;">
            </a>
            <div class="modal fade" id="attachmentModal-<?php echo e($message->id); ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lampiran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="<?php echo e($message->attachment_url); ?>" class="img-fluid rounded">
                </div>
              </div></div>
            </div>
        <?php else: ?>
            <a href="<?php echo e($message->attachment_url); ?>" target="_blank" class="file-attachment-link">
                📎 <?php echo e(basename($message->attachment)); ?>

            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

                        <div class="message-text-v2"><?php echo nl2br($message->message); ?></div>
                        <div class="message-time-v2 mt-1"><?php echo e($message->created_at->format('H:i')); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-5 my-auto">
                    <i class="bi bi-chat-left-quote fs-1 mb-3"></i>
                    <p>Belum ada pesan. Mulai percakapan Anda!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="chat-input-area-v2 fixed-bottom">
        <div class="container-fluid">
             <?php if($chatSession->status_pengaduan === 'selesai' && $chatSession->pengaduan_id && $chatSession->pengaduan->status === 'resolved'): ?>
                <div class="py-3 text-center text-muted">
                    <i class="bi bi-check-circle-fill text-success me-1"></i> Pengaduan terkait (#<?php echo e($chatSession->pengaduan_id); ?>) telah selesai. Diskusi ditutup.
                </div>
            <?php else: ?>
            <form id="sendMessageForm" action="<?php echo e(route('chat.send', $chatSession->id)); ?>" method="POST" enctype="multipart/form-data" class="py-2">
                <?php echo csrf_field(); ?>
                <div id="filePreviewContainer" class="mb-2 d-none">
                    <div class="alert alert-light alert-dismissible fade show p-2 d-flex align-items-center" role="alert" style="font-size: 0.85rem;">
                        <i class="bi bi-file-earmark-check-fill text-success me-2"></i>
                        <span id="fileNamePreview" class="text-truncate"></span>
                        <button type="button" class="btn-close btn-sm p-1 ms-auto" id="removeFilePreview" aria-label="Hapus file"></button>
                    </div>
                </div>
                <div class="input-group align-items-end">
                    <label class="btn btn-input-action-v2" for="buktiInputFile" title="Lampirkan File">
                        <i class="bi bi-paperclip"></i>
                    </label>
                    <input type="file" class="d-none" id="buktiInputFile" name="bukti" accept="image/*,.pdf,.doc,.docx,.txt">
                    
                    <textarea class="form-control input-text-v2" id="messageInput" name="message" placeholder="Ketik pesan..." rows="1"></textarea>
                    
                    <button type="submit" class="btn btn-input-action-v2 btn-send-v2" title="Kirim Pesan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>


    <?php if($locked): ?>
        <div id="location-gate"
             class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
             style="background: rgba(255,255,255,.96); z-index: 2000;">
            <div class="text-center p-4 border rounded bg-white" style="max-width:420px;">
                <h5 class="mb-2">Izinkan Akses Lokasi</h5>
                <p class="text-muted mb-3">
                    Kami perlu lokasi Anda untuk memproses pengaduan. Klik tombol di bawah lalu pilih <b>Allow/Izinkan</b>.
                </p>
                <div id="gate-alert" class="alert alert-danger d-none mb-3"></div>
                <button id="btn-enable-location" class="btn btn-primary w-100 mb-2">Izinkan Lokasi</button>
                <button id="btn-retry" class="btn btn-outline-secondary w-100 d-none">Coba Lagi</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    :root {
        --chat-header-height: 65px;
        --chat-input-area-min-height: 70px;
        --chat-premium-bg: #f4f8fb;
        --chat-bubble-sent-bg: var(--primary-color, #007bff);
        --chat-bubble-sent-text: #ffffff;
        --chat-bubble-received-bg: #ffffff;
        --chat-bubble-received-text: #212529;
        --chat-bubble-system-bg: #eef2f7;
        --chat-bubble-system-text: #435f7a;
        --chat-text-color: #343a40;
        --chat-time-color: #8696a0;
        --chat-sender-name-color: var(--primary-color, #0056b3);
        --chat-border-color: #e0e5eb;
}

    .chat-page-container-v2 {
        background-color: var(--chat-premium-bg);
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow: hidden;
    }

    .chat-header-v2 {
        height: var(--chat-header-height);
        background-color: #ffffff;
        border-bottom: 1px solid var(--chat-border-color);
        z-index: 1030;
        padding: 0 1rem;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
    }
    .chat-header-v2 .btn-icon-v2 {
        color: #495057;
        font-size: 1.25rem;
        padding: 0.5rem;
        background: none;
        border: none;
    }
    .chat-header-v2 .btn-icon-v2:hover {
        color: var(--chat-bubble-sent-bg);
    }
    .chat-title-info-v2 h5 {
        color: var(--chat-text-color);
    }

    .chat-content-area-v2 {
        flex-grow: 1;
        overflow-y: hidden;
        padding-top: var(--chat-header-height);
        padding-bottom: var(--chat-input-area-min-height); 
        display: flex;
        flex-direction: column;
    }

    .chat-container-v2 {
        flex-grow: 1;
        overflow-y: auto;
        padding: 1rem 1.5rem; 
        display: flex;
        flex-direction: column;
    }
    .chat-container-v2::-webkit-scrollbar { width: 6px; }
    .chat-container-v2::-webkit-scrollbar-track { background: transparent; }
    .chat-container-v2::-webkit-scrollbar-thumb { background: #ced4da; border-radius: 3px; }
    .chat-container-v2::-webkit-scrollbar-thumb:hover { background: #adb5bd; }

    .chat-message-wrapper-v2 {
        display: flex;
        margin-bottom: 0.5rem; 
        width: 100%;
    }
    .chat-message-wrapper-v2.sent { justify-content: flex-end; }
    .chat-message-wrapper-v2.received { justify-content: flex-start; }
 

    .chat-message-bubble-v2 {
        padding: 0.6rem 1rem; 
        border-radius: 18px; 
        max-width: 70%;
        word-break: break-word;
        position: relative;
        box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        font-size: 0.9rem;
        line-height: 1.5;
    }
    .chat-message-wrapper-v2.sent .chat-message-bubble-v2 {
        background-color: var(--chat-bubble-sent-bg);
        color: var(--chat-bubble-sent-text);
        border-bottom-right-radius: 6px;
    }
    .chat-message-wrapper-v2.received .chat-message-bubble-v2 {
        background-color: var(--chat-bubble-received-bg);
        color: var(--chat-bubble-received-text);
        border: 1px solid var(--chat-border-color);
        border-bottom-left-radius: 6px;
    }
    .chat-message-bubble-v2.chat-message-system-v2 { 
        background-color: var(--chat-bubble-system-bg);
        color: var(--chat-bubble-system-text);
        border: 1px solid #d1d7e0;
        max-width: 80%; 
        align-self: flex-start; 
        border-bottom-left-radius: 6px; 
        box-shadow: 0 1px 1px rgba(0,0,0,0.05);
    }

    .chat-message-wrapper-v2.received.system-message-wrapper .chat-message-bubble-v2 {

    }


    .message-sender-name-v2 {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--chat-sender-name-color);
        margin-bottom: 0.2rem;
    }
    .chat-message-bubble-v2.chat-message-system-v2 .message-sender-name-v2 {
         color: var(--chat-bubble-system-text); 
         opacity: 0.9;
    }
    .message-text-v2 {  }
    .message-time-v2 {
        font-size: 0.65rem;
        opacity: 0.7;
        text-align: right;
    }
    .chat-message-wrapper-v2.sent .message-time-v2 { color: rgba(255,255,255,0.7); }
    .chat-message-wrapper-v2.received .message-time-v2 { color: var(--chat-time-color); }
    .chat-message-bubble-v2.chat-message-system-v2 .message-time-v2 { color: var(--chat-time-color); }


    .chat-input-area-v2 {
        background-color: #f0f2f5; 
        border-top: 1px solid var(--chat-border-color);
        z-index: 1030;
        position: fixed; 
        bottom: 0;
        left: 0;
        right: 0;
    }
    .chat-input-area-v2 .input-group {
        background-color: #ffffff;
        border-radius: 2rem;
        padding: 0.4rem;
        margin: 0.5rem 0; 
        border: 1px solid var(--chat-border-color);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .input-text-v2 {
        border: none;
        background-color: transparent;
        resize: none;
        height: auto;
        min-height: calc(1.5em + 0.5rem + 2px);
        max-height: 90px;
        padding: 0.5rem 0.8rem;
        box-shadow: none !important;
        font-size: 0.9rem;
        line-height: 1.4;
    }
    .input-text-v2:focus { background-color: transparent; }

    .btn-input-action-v2 {
        background-color: transparent;
        border: none;
        color: #5f6368;
        font-size: 1.3rem;
        padding: 0.4rem 0.7rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease;
    }
    .btn-input-action-v2:hover { color: var(--chat-bubble-sent-bg); }
    .btn-input-action-v2.btn-send-v2 { color: var(--chat-bubble-sent-bg); }
    .btn-input-action-v2.btn-send-v2:hover { color: var(--primary-color); }

    .file-attachment-link {
        display: inline-block;
        max-width: 250px;          /* batas lebar nama */
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;   /* potong jadi ... */
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 6px 12px;
        border-radius: 20px;
        color: #212529;
        font-weight: 500;
        font-size: 0.9rem;
        text-decoration: none;
    }
    .file-attachment-link:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatContainer = document.getElementById('chatContainer');
        const messageInput = document.getElementById('messageInput');
        const fileInput = document.getElementById('buktiInputFile');
        const filePreviewContainer = document.getElementById('filePreviewContainer');
        const fileNamePreview = document.getElementById('fileNamePreview');
        const removeFilePreview = document.getElementById('removeFilePreview');
        const sendMessageForm = document.getElementById('sendMessageForm');

        function scrollToBottom() {
            if (chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        }
        scrollToBottom();

        if(messageInput) {
            function autoResizeTextarea() {
                messageInput.style.height = 'auto';
                let newHeight = messageInput.scrollHeight;
                const maxHeight = 90;
                if (newHeight > maxHeight) {
                    newHeight = maxHeight;
                    messageInput.style.overflowY = 'auto';
                } else {
                    messageInput.style.overflowY = 'hidden';
                }
                messageInput.style.height = newHeight + 'px';
            }
            messageInput.addEventListener('input', autoResizeTextarea);
            autoResizeTextarea();

            messageInput.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    if (messageInput.value.trim() !== '' || fileInput.files.length > 0) {
                        sendMessageForm.submit();
                    }
                }
            });
        }
        
        if (sendMessageForm) {
            sendMessageForm.addEventListener('submit', function() {
                setTimeout(() => {
                    if (messageInput) {
                        messageInput.value = '';
                        autoResizeTextarea();
                    }
                    if (fileInput) fileInput.value = '';
                    if (filePreviewContainer) filePreviewContainer.classList.add('d-none');
                }, 0);
            });
        }
        
        if (fileInput && filePreviewContainer && fileNamePreview && removeFilePreview) {
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    fileNamePreview.textContent = this.files[0].name;
                    filePreviewContainer.classList.remove('d-none');
                } else {
                    filePreviewContainer.classList.add('d-none');
                }
            });
            removeFilePreview.addEventListener('click', function() {
                fileInput.value = '';
                filePreviewContainer.classList.add('d-none');
            });
        }

        // ===== Tandai pesan terbaca + broadcast perubahan count =====
    (function markMessagesAsReadAndRequestGlobalUpdate(){
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch("<?php echo e(route('chat.mark-read', $chatSession->id)); ?>", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
        }).then(r => r.ok ? r.json() : Promise.reject()).then(data=>{
            if (data.success) document.dispatchEvent(new CustomEvent('requestUnreadCountUpdate'));
        }).catch(()=>{});
    })();

    // ===== Pusher (optional, guard kalau lib belum ada) =====
    const pusherAppKey = '<?php echo e(env("PUSHER_APP_KEY")); ?>';
    const pusherAppCluster = '<?php echo e(env("PUSHER_APP_CLUSTER")); ?>';
    const currentUserId = <?php echo e(auth()->id()); ?>;
    const chatSessionId = <?php echo e($chatSession->id); ?>;
    const authUserIsAdminGlobal = <?php echo e(auth()->user()->isAdmin() ? 'true' : 'false'); ?>;
    const chatPartnerUserIdGlobal = <?php echo e($chatSession->user_id); ?>;

    if (window.Pusher && pusherAppKey && pusherAppCluster) {
        const pusher = new Pusher(pusherAppKey, { cluster: pusherAppCluster, encrypted: true });
        const channelToListenTo = authUserIsAdminGlobal ? `chat.${chatPartnerUserIdGlobal}` : `chat.${currentUserId}`;
        const ch = pusher.subscribe(channelToListenTo);

        ch.bind('App\\Events\\NewChatMessage', function(data) {
            if (data.chat_session_id == chatSessionId) {
                let wrapperClass = 'received', bubbleClass = 'chat-message-received-v2';
                const senderId = data.sender_id || null;
                if (senderId === currentUserId) { wrapperClass='sent'; bubbleClass='chat-message-sent-v2'; }
                else if (data.sender_type === 'system') { wrapperClass='received'; bubbleClass='chat-message-system-v2'; }
                appendMessageToChatUI(data, wrapperClass, bubbleClass);
                if (senderId !== currentUserId && data.sender_type !== 'system') {
                    document.dispatchEvent(new CustomEvent('requestUnreadCountUpdate'));
                }
            }
        });
    }

    function appendMessageToChatUI(data, wrapperClass, bubbleClass) {
        if (!chatContainer) return;
        const wrap = document.createElement('div');
        wrap.classList.add('chat-message-wrapper-v2', wrapperClass);

        const bubble = document.createElement('div');
        bubble.classList.add('chat-message-bubble-v2', bubbleClass);

        let senderNameHTML = '';
        if (wrapperClass === 'received' && data.sender_type !== 'system' && data.sender_name) {
            senderNameHTML = `<div class="message-sender-name-v2">${escapeHtml(data.sender_name)}</div>`;
        } else if (data.sender_type === 'system') {
            senderNameHTML = `<div class="message-sender-name-v2">Chatbot Puskesmas</div>`;
        }

        // escape konten
        const messageTextHTML = nl2br(escapeHtml(data.message));

        bubble.innerHTML = `${senderNameHTML}
            <div class="message-text-v2">${messageTextHTML}</div>
            <div class="message-time-v2 mt-1">${formatTime(new Date(data.created_at))}</div>`;

        wrap.appendChild(bubble);
        chatContainer.appendChild(wrap);
        scrollToBottom();
    }
    function formatTime(d){ return `${d.getHours().toString().padStart(2,'0')}:${d.getMinutes().toString().padStart(2,'0')}`; }
    function escapeHtml(s){ return (s==null)?'':s.toString().replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#039;"); }
    function nl2br(s){ return (s==null)?'':s.replace(/(?:\r\n|\r|\n)/g,'<br>'); }

        // ===== Mini Map =====
        const hasLocation = <?php echo e(($chatSession->latitude && $chatSession->longitude) ? 'true' : 'false'); ?>;
        if (hasLocation && document.getElementById('mini-map')){
            const map = L.map('mini-map').setView([<?php echo e($chatSession->latitude ?? 0); ?>, <?php echo e($chatSession->longitude ?? 0); ?>], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19, attribution:'© OpenStreetMap'}).addTo(map);
            L.marker([<?php echo e($chatSession->latitude ?? 0); ?>, <?php echo e($chatSession->longitude ?? 0); ?>]).addTo(map);
        }

        // ===== Gate Lokasi =====
        const gate = document.getElementById('location-gate');
        if (gate){
            const btn = document.getElementById('btn-enable-location');
            const retryBtn = document.getElementById('btn-retry');
            const alertBox = document.getElementById('gate-alert');
            const saveUrl = "<?php echo e(route('chat.session.save-location', $chatSession->id)); ?>";
            const token = "<?php echo e(csrf_token()); ?>";

            function showError(msg){
                alertBox.textContent = msg;
                alertBox.classList.remove('d-none');
                retryBtn.classList.remove('d-none');
            }

            btn.addEventListener('click', function(){
                if (!navigator.geolocation){ showError('Browser Anda tidak mendukung geolokasi.'); return; }
                navigator.geolocation.getCurrentPosition(async (pos)=>{
                    try{
                        const body = new URLSearchParams();
                        body.append('_token', token);
                        body.append('latitude',  pos.coords.latitude);
                        body.append('longitude', pos.coords.longitude);

                        const res = await fetch(saveUrl, { method:'POST', headers:{'Accept':'application/json'}, body });
                        if (!res.ok){ showError('Gagal menyimpan lokasi di server. Coba lagi.'); return; }

                        gate.remove();
                        location.reload();
                    }catch(e){
                        showError('Terjadi kesalahan jaringan. Coba lagi.');
                    }
                }, (err)=>{
                    if (err.code === err.PERMISSION_DENIED){
                        showError('Akses lokasi ditolak. Aktifkan izin lokasi pada browser, lalu klik "Coba Lagi".');
                    } else {
                        showError('Tidak bisa mendapatkan lokasi (' + err.message + ').');
                    }
                }, { enableHighAccuracy:true, timeout:10000 });
            });

            retryBtn.addEventListener('click', ()=>location.reload());
        }
    });
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/chat/show.blade.php ENDPATH**/ ?>