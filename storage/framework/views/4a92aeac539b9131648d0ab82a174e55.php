<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sistem Pengaduan - UPT Puskesmas Kramatwatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c9f74;
            --secondary-color: #15be77;
            --light-color: #e8f5e9;
            --dark-color: #003d29;
            --sidebar-width: 260px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar .sidebar-header {
            padding: 15px 20px;
            background-color: var(--primary-color);
            color: white;
            text-align: center;
        }
        
        .sidebar .sidebar-brand {
            font-size: 1.2rem;
            font-weight: 700;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .sidebar .sidebar-brand i {
            font-size: 1.8rem;
            margin-right: 10px;
        }
        
        .sidebar .nav-item {
            margin: 5px 10px;
        }
        
        .sidebar .nav-link {
            color: #333;
            border-radius: 5px;
            padding: 10px 15px;
            margin: 2px 0;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .sidebar .nav-link:hover {
            background-color: var(--light-color);
            color: var(--primary-color);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .sidebar-divider {
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            margin: 15px 0;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            min-height: 100vh;
            padding: 20px;
            padding-top: 70px;
        }
        
        /* Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: 60px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 20px;
            transition: all 0.3s;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            border-bottom: none;
            background-color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Stats cards */
        .stat-card {
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            height: 100%;
        }
        
        .stat-card i {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .stat-card-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        }
        
        .stat-card-warning {
            background: linear-gradient(45deg, #ff9800, #ffb74d);
        }
        
        .stat-card-info {
            background: linear-gradient(45deg, #03a9f4, #4fc3f7);
        }
        
        .stat-card-success {
            background: linear-gradient(45deg, #4caf50, #81c784);
        }
        
        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* Tables */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 5px;
        }
        
        .table th {
            background-color: #f8f9fa;
            border: none;
            padding: 12px 15px;
            font-weight: 600;
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table tbody tr {
            background-color: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            transition: transform 0.3s;
        }
        
        .table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        /* Forms */
        .form-control, .form-select {
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(44, 159, 116, 0.25);
        }
        
        /* Notification Icon */
        .notification-icon {
            position: relative;
            cursor: pointer;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background-color: #dc3545;
            color: white;
            font-size: 0.7rem;
            border-radius: 50%;
        }
        
        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                width: 0;
                padding: 0;
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                width: var(--sidebar-width);
                transform: translateX(0);
            }
            
            .main-content, .top-navbar {
                margin-left: 0;
                left: 0;
            }
            
            .sidebar-toggler {
                display: block !important;
            }
        }
        
        /* Toggle button for mobile */
        .sidebar-toggler {
            display: none;
            background-color: transparent;
            border: none;
            font-size: 1.5rem;
            margin-right: 10px;
            cursor: pointer;
            color: var(--primary-color);
        }
        
        /* Pasien Interface (non-dashboard style) */
        .pasien-container {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .pasien-navbar {
            background-color: var(--primary-color);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .pasien-navbar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            margin: 0 10px;
            transition: color 0.3s;
        }
        
        .pasien-navbar .nav-link:hover,
        .pasien-navbar .nav-link.active {
            color: white;
        }
        
        .pasien-hero {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        
        .pengaduan-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            background-color: white;
            transition: transform 0.3s;
        }
        
        .pengaduan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .pengaduan-card .card-header {
            display: flex;
            justify-content: space-between;
            background-color: #f8f9fa;
        }
        
        .pengaduan-card .card-body {
            padding: 20px;
        }
        
        .badge {
            padding: 7px 12px;
            border-radius: 30px;
            font-weight: 500;
        }
        
       /* Chat Interface */
        .chat-float-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .chat-float-button:hover {
            background-color: var(--secondary-color);
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->isPasien()): ?>

            <nav class="navbar navbar-expand-lg pasien-navbar">
                <div class="container">
                    <a class="navbar-brand text-white d-flex align-items-center" href="/">
                        <i class="bi bi-heart-pulse me-2"></i>
                        <span>Puskesmas Kramatwatu</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('pasien.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('pasien.dashboard')); ?>">
                                    <i class="bi bi-house me-1"></i> Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('pengaduan.index') ? 'active' : ''); ?>" href="<?php echo e(route('pengaduan.index')); ?>">
                                    <i class="bi bi-chat-left-text me-1"></i> Pengaduan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('chat.index') ? 'active' : ''); ?>" href="<?php echo e(route('chat.index')); ?>">
                                    <i class="bi bi-chat-dots me-1"></i> Chat
                                    <span id="unreadBadge" class="badge bg-danger d-none">0</span>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle me-1"></i> <?php echo e(auth()->user()->name); ?>

                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li>
                                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <div class="container py-4">
                <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php echo $__env->yieldContent('content'); ?>
            </div>
            
            <!-- Floating Chat Button for Pasien -->
            <?php if(!request()->routeIs('chat.*')): ?>
            <a href="<?php echo e(route('chat.session.create')); ?>" class="chat-float-button">
                <i class="bi bi-chat-dots-fill"></i>
            </a>
            <?php endif; ?>
        <?php else: ?>
            <!-- Admin Dashboard -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-brand">
                        <i class="bi bi-heart-pulse"></i>
                        <span>UPT Puskesmas</span>
                    </div>
                </div>
                
                <ul class="nav flex-column pt-2">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">
                            <i class="bi bi-people"></i> Data Pengguna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('kategori.*') ? 'active' : ''); ?>" href="<?php echo e(route('kategori.index')); ?>">
                            <i class="bi bi-tags"></i> Kategori
                        </a>
                    </li>
                    <div class="sidebar-divider"></div>
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('pengaduan.*') ? 'active' : ''); ?>" href="<?php echo e(route('pengaduan.index')); ?>">
                            <i class="bi bi-chat-left-text"></i> Pengaduan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('chat.*') ? 'active' : ''); ?>" href="<?php echo e(route('chat.index')); ?>">
                            <i class="bi bi-chat-dots"></i> 
                            <span>Chat</span>
                            <span id="sidebarUnreadBadge" class="badge bg-danger ms-auto d-none">0</span>
                        </a>
                    </li>
                </ul>
                
                <div class="sidebar-divider"></div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="nav-link text-start w-100" style="background:none; border:none;">
                                <i class="bi bi-box-arrow-left"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            
            <div class="top-navbar">
                <button class="sidebar-toggler" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-circle me-2"></i>
                        <span><?php echo e(auth()->user()->name); ?></span>
                    </div>
                    <div class="d-flex">
                        <div class="notification-icon me-3">
                            <a href="<?php echo e(route('chat.index')); ?>" class="text-dark">
                                <i class="bi bi-chat-dots fs-5"></i>
                                <span id="topNavUnreadBadge" class="notification-badge d-none">0</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="main-content">
                <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <?php echo $__env->yieldContent('content'); ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>


    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
  
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
            
  
            document.addEventListener('click', function(event) {
                if (sidebar && sidebar.classList.contains('show') && 
                    !sidebar.contains(event.target) && 
                    event.target !== sidebarToggle) {
                    sidebar.classList.remove('show');
                }
            });
            
     
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            <?php if(auth()->guard()->check()): ?>
                // Unread messages count
                function updateUnreadCount() {
                    fetch('<?php echo e(route("chat.unread-count")); ?>')
                        .then(response => response.json())
                        .then(data => {
                            const badges = [
                                document.getElementById('unreadBadge'),
                                document.getElementById('sidebarUnreadBadge'),
                                document.getElementById('topNavUnreadBadge')
                            ];
                            
                            badges.forEach(badge => {
                                if (badge) {
                                    if (data.count > 0) {
                                        badge.textContent = data.count;
                                        badge.classList.remove('d-none');
                                    } else {
                                        badge.classList.add('d-none');
                                    }
                                }
                            });
                        });
                }
                
                updateUnreadCount();
                setInterval(updateUnreadCount, 30000);
                
                <?php if(auth()->user()->isAdmin()): ?>

                    const pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY")); ?>', {
                        cluster: '<?php echo e(env("PUSHER_APP_CLUSTER")); ?>',
                        encrypted: true
                    });
   
                    const channel = pusher.subscribe('admin-notifications');
   
                    const userChannel = pusher.subscribe('private-admin-notifications');
                    userChannel.bind('App\\Events\\NewChatMessage', function(data) {
      
                        updateUnreadCount();
                      
                        if (!window.location.href.includes('/chat/')) {
                            const audio = new Audio('/notification.mp3');
                            audio.play();
                        }
                    });
                <?php else: ?>
                  
                    const pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY")); ?>', {
                        cluster: '<?php echo e(env("PUSHER_APP_CLUSTER")); ?>',
                        encrypted: true
                    });

                    const channel = pusher.subscribe('chat.<?php echo e(auth()->id()); ?>');

                    channel.bind('App\\Events\\NewChatMessage', function(data) {

                        updateUnreadCount();
                        
                        if (!window.location.href.includes('/chat/')) {
                            const audio = new Audio('/notification.mp3');
                            audio.play();
                        }
                    });
                <?php endif; ?>
            <?php endif; ?>
        });
    </script>
    
    <?php echo $__env->yieldContent('scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/layouts/app.blade.php ENDPATH**/ ?>