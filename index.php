<?php
require_once 'config/config.php';

// Redirect ke dashboard jika sudah login
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Sistem Point of Sale Modern</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Landing Page Specific Overrides */
        :root {
            --primary-brown: #3E3028;
            --secondary-pink: #FFDFDF;
            --hero-bg: #F5C4C4;
            --bg-white: #FFFFFF;
        }

        body {
            background-color: var(--bg-white);
            font-family: 'Quicksand', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navigation */
        .navbar {
            background: var(--primary-brown);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .logo-text {
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--secondary-pink);
        }

        .btn-login {
            background: var(--secondary-pink);
            color: var(--primary-brown) !important;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 700 !important;
            transition: transform 0.2s;
        }

        .btn-login:hover {
            background: #ffb0d9;
            transform: translateY(-2px);
            color: var(--primary-brown);
        }

        /* Hero Section */
        .hero {
            padding: 160px 20px 100px;
            text-align: center;
            background: var(--hero-bg);
            border-bottom-left-radius: 60px;
            border-bottom-right-radius: 60px;
        }

        .hero-img {
            max-width: 250px;
            margin-bottom: 0px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--primary-brown);
            font-weight: 800;
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            color: #5d4037;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-hero {
            background: var(--primary-brown);
            color: var(--secondary-pink);
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-hero:hover {
            background: #2D221C;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(62, 48, 40, 0.3);
            color: #fff;
        }

        /* Features Section */
        .features {
            padding: 80px 20px;
            background: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 60px;
            color: var(--primary-brown);
            font-weight: 800;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 25px;
            border: 2px solid #FFF0F5; /* Very subtle pink border */
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        }

        .feature-card:hover {
            border-color: var(--secondary-pink);
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(255, 195, 226, 0.3);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: inline-block;
            filter: grayscale(0.2);
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--primary-brown);
            font-weight: 700;
        }

        .feature-card p {
            font-size: 0.95rem;
            color: #777;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats {
            background: var(--primary-brown);
            color: white;
            padding: 80px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            margin-bottom: 10px;
            color: var(--secondary-pink);
            font-weight: 800;
        }

        .stat-item p {
            font-size: 1.1rem;
            opacity: 0.9;
            color: #fff;
            font-weight: 500;
        }

        /* CTA Section */
        .cta {
            padding: 100px 20px;
            text-align: center;
            background: white;
        }

        .cta h2 {
            font-size: 2.2rem;
            margin-bottom: 15px;
            color: var(--primary-brown);
            font-weight: 800;
        }

        .cta p {
            color: #666;
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        /* Footer */
        .footer {
            background: #2D221C;
            color: #DDD;
            padding: 40px 20px;
            text-align: center;
            font-size: 0.9rem;
            border-top: 1px solid #3E3028;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo-area">
                <img src="assets/img/sidebar.png" alt="Logo" width="50" style="width:50px;">
            </a>
            <div class="nav-links">
                <a href="#features">Fitur</a>
                <a href="#about">Tentang</a>
                <a href="login.php" class="btn-login">Masuk</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <img src="assets/img/login.png" alt="POS Paw Cafe" class="hero-img">
        <h1>POS Paw Cafe</h1>
        <p>Sistem POS untuk pet cafe yang nyaman dan efisien.</p>
        <div class="hero-buttons">
            <a href="login.php" class="btn-hero">Mulai Sekarang</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan Paw Cafe</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🐾</div>
                    <h3>Menu Cafe</h3>
                    <p>Kelola coffee, snack, dessert, hingga cat treats dengan sistem yang rapi.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">☕</div>
                    <h3>POS Modern</h3>
                    <p>Transaksi cepat dengan tampilan cozy khas café.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Manajemen Stok</h3>
                    <p>Pantau stok makanan & perlengkapan kucing dengan notifikasi otomatis.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Reservasi</h3>
                    <p>Reservasi meja atau sesi bermain dengan kucing langsung dari sistem.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛁</div>
                    <h3>Grooming</h3>
                    <p>Kelola layanan grooming, jadwal, harga, dan status grooming.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Pembayaran</h3>
                    <p>Cash, QRIS, transfer bank.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>100%</h3>
                    <p>Akurat</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Tersedia</p>
                </div>
                <div class="stat-item">
                    <h3>10+</h3>
                    <p>Kucing Ramah</p>
                </div>
                <div class="stat-item">
                    <h3>∞</h3>
                    <p>Transaksi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="about">
        <div class="container">
            <h2>Siap Menjalankan Pet Cafe Lebih Mudah?</h2>
            <p>Paw Café POS hadir untuk membuat operasional café & grooming menjadi lebih efisien.</p>
            <a href="login.php" class="btn-hero">Login Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Kelompok 3 - Paw Café POS</p>
            <p style="margin-top:5px; font-size:0.85rem; opacity:0.7;">Dibuat dengan 🐾 dan cinta untuk pet café</p>
        </div>
    </footer>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
