<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-outline-light:hover {
            color: var(--primary-color);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://img.freepik.com/free-photo/blur-hospital_1203-7957.jpg?size=626&ext=jpg&ga=GA1.1.735520172.1710806400&semt=ais');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }
        
        .hero h1 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        /* Features */
        .features {
            padding: 80px 0;
        }
        
        .feature-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 10px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            background-color: var(--light-color);
            color: var(--primary-color);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
        
        /* Call to Action */
        .cta {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
        }
        
        /* Navbar */
        .navbar {
            transition: all 0.3s;
            padding: 15px 0;
        }
        
        .navbar-scrolled {
            background-color: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-scrolled .nav-link, 
        .navbar-scrolled .navbar-brand {
            color: #333 !important;
        }
        
        /* Footer */
        footer {
            background-color: #333;
            color: white;
            padding: 50px 0;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .social-icons {
            font-size: 1.5rem;
        }
        
        .social-icons a {
            color: rgba(255, 255, 255, 0.7);
            margin-right: 15px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            color: white;
        }
        
        /* Floating Chat Button */
        .chat-button {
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
        
        .chat-button:hover {
            background-color: var(--secondary-color);
            transform: scale(1.1);
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 767.98px) {
            .hero {
                padding: 80px 0;
                text-align: center;
            }
            
            .hero-buttons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <i class="bi bi-heart-pulse me-2"></i>
                <span>Puskesmas Kramatwatu</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link">Dashboard</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('pasien.dashboard')); ?>" class="nav-link">Dashboard</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="nav-link bg-transparent border-0">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold mb-4">Layanan Pengaduan Pasien</h1>
                    <h3 class="mb-4">UPT Puskesmas Kramatwatu</h3>
                    <p class="lead mb-5">
                        Sampaikan pengaduan, kritik, atau saran Anda untuk pelayanan yang lebih baik di UPT Puskesmas Kramatwatu.
                    </p>
                    <div class="d-flex gap-3 hero-buttons">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-primary btn-lg px-4">Dashboard</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('pasien.dashboard')); ?>" class="btn btn-primary btn-lg px-4">Dashboard</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg px-4">Login</a>
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg px-4">Daftar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tentang Layanan Pengaduan</h2>
                <p class="lead text-muted">Menyediakan kemudahan dan transparansi dalam menyampaikan pengaduan</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h4>Chat Real-time</h4>
                        <p>Sampaikan pengaduan Anda melalui fitur chat yang mudah digunakan dan responsif.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Keamanan Informasi</h4>
                        <p>Data dan informasi pribadi Anda terjamin keamanannya dengan sistem enkripsi yang kami gunakan.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4>Monitoring Progres</h4>
                        <p>Pantau status pengaduan Anda secara real-time melalui dashboard yang mudah diakses.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Mulai Sampaikan Pengaduan Anda Sekarang</h2>
            <p class="lead mb-4">Bergabunglah dengan kami untuk menciptakan pelayanan kesehatan yang lebih baik di UPT Puskesmas Kramatwatu</p>
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isPasien()): ?>
                    <a href="<?php echo e(route('chat.session.create')); ?>" class="btn btn-light btn-lg px-5">Buat Pengaduan</a>
                <?php else: ?>
                    <a href="<?php echo e(route('pengaduan.index')); ?>" class="btn btn-light btn-lg px-5">Lihat Pengaduan</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg px-5">Daftar Sekarang</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-4">UPT Puskesmas Kramatwatu</h5>
                    <p>Jln Raya Serang - Cilegon Km 8, Kramatwatu, Desa Kramatwatu, Kecamatan Kramatwatu, Kabupaten Serang, Banten.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-4">Navigasi</h5>
                    <ul class="footer-links">
                        <li><a href="/">Beranda</a></li>
                        <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
                        <li><a href="<?php echo e(route('register')); ?>">Daftar</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4">
                    <h5 class="fw-bold mb-4">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="bi bi-telephone me-2"></i> (0254) 123456</li>
                        <li><i class="bi bi-envelope me-2"></i> info@puskesmaskramatwatu.go.id</li>
                        <li><i class="bi bi-clock me-2"></i> Senin - Jumat: 08:00 - 16:00</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-4 text-center">
                <p class="mb-0">&copy; <?php echo e(date('Y')); ?> UPT Puskesmas Kramatwatu. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Chat Button -->
    <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->isPasien()): ?>
            <a href="<?php echo e(route('chat.session.create')); ?>" class="chat-button">
                <i class="bi bi-chat-dots-fill"></i>
            </a>
        <?php endif; ?>
    <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="chat-button" title="Login untuk mulai chat">
            <i class="bi bi-chat-dots-fill"></i>
        </a>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Lenovo\OneDrive\Documents\2025\puskesmas-web\resources\views/welcome.blade.php ENDPATH**/ ?>