<?php
session_start();
require_once 'config.php';

// 🔹 Ambil semua data bus dari database yang statusnya 'ready'
try {
    $stmt = $pdo->prepare("SELECT * FROM bus WHERE status = 'ready' ORDER BY created_at DESC");
    $stmt->execute();
    $buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus-Dam - Sewa Bus Terpercaya & Nyaman</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/landingPage.css">
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <!-- <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-bus-front-fill"></i> Bus-Dam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#buses">Bus</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav> -->


    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-bus-front-fill"></i> Bus-Dam
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#buses">Bus</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Jika sudah login -->
                        <li class="nav-item ms-2">
                            <a class="btn btn-outline-primary" href="pesanan-saya.php">
                                <i class="bi bi-receipt me-1"></i> Pesanan Saya
                            </a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-login" href="logout.php">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Jika belum login -->
                        <li class="nav-item ms-2">
                            <a class="btn btn-login" href="login.php">
                                <i class="bi bi-person-fill me-1"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>Sewa Bus Terpercaya & Nyaman</h1>
                    <p>Nikmati perjalanan yang aman, nyaman, dan terjangkau bersama layanan sewa bus profesional kami. Tersedia berbagai pilihan bus untuk kebutuhan Anda.</p>
                    <div>
                        <a href="pesan-bus.php" class="btn btn-hero">Pesan Sekarang</a>
                        <a href="https://wa.me/6289515888823" target="_blank" class="btn btn-hero btn-hero-secondary">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image">
                    <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=500&h=400&fit=crop" alt="Bus">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES SECTION ===== -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Memilih Bus-Dam?</h2>
                <p>Kami menyediakan layanan sewa bus terbaik dengan harga kompetitif dan kenyamanan maksimal</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3>Aman & Terpercaya</h3>
                        <p>Semua bus telah melalui inspeksi keselamatan berkala dan diasuransikan penuh</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <h3>Harga Terjangkau</h3>
                        <p>Nikmati harga kompetitif dengan kualitas layanan terbaik di kelasnya</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3>Sopir Profesional</h3>
                        <p>Sopir berpengalaman, terlatih, dan berlisensi untuk kenyamanan perjalanan Anda</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <h3>Layanan 24/7</h3>
                        <p>Tim customer service kami siap membantu Anda kapan saja sepanjang hari</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BUSES SECTION ===== -->
    <!-- <section class="buses" id="buses">
        <div class="container">
            <div class="section-title">
                <h2>Armada Bus Kami</h2>
                <p>Pilih dari berbagai jenis bus yang sesuai dengan kebutuhan Anda</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="bus-card">
                        <div class="bus-image">
                            <img src="https://images.unsplash.com/photo-1570125909232-eb263c188f7e?w=400&h=300&fit=crop" alt="Bus Luxury">
                        </div>
                        <div class="bus-card-body">
                            <div class="bus-name">Mercedes Benz Jet</div>
                            <div class="bus-type">Premium Class</div>
                            <div class="bus-features">
                                <div class="bus-feature">
                                    <i class="bi bi-people"></i>
                                    <span>45 Orang</span>
                                </div>
                                <div class="bus-feature">
                                    <i class="bi bi-snow"></i>
                                    <span>AC Penuh</span>
                                </div>
                                <div class="bus-feature">
                                    <i class="bi bi-wifi"></i>
                                    <span>WiFi</span>
                                </div>
                            </div>
                            <div class="bus-price">Rp 2.000.000/Hari</div>
                            <button class="btn btn-book">Pesan Sekarang</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- ===== BUSES SECTION ===== -->
    <section class="buses" id="buses">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2>Armada Bus Kami</h2>
                <p>Pilih dari berbagai jenis bus yang sesuai dengan kebutuhan Anda</p>
            </div>

            <div class="row g-4">
                <?php if (count($buses) > 0): ?>
                    <?php foreach ($buses as $bus): ?>
                        <div class="col-md-4">
                            <div class="bus-card">
                                <div class="bus-image">
                                    <?php
                                    // Cek apakah ada nama file gambar di database
                                    $gambarPath = !empty($bus['gambar'])
                                        ? "assets/uploads/" . htmlspecialchars($bus['gambar'])
                                        : "assets/img/ilustrasi-bus.png";
                                    ?>
                                    <img src="<?= $gambarPath ?>" alt="<?= htmlspecialchars($bus['nama_bus']) ?>">
                                </div>

                                <div class="bus-card-body">
                                    <div class="bus-name"><?= htmlspecialchars($bus['nama_bus']) ?></div>
                                    <div class="bus-type"><?= htmlspecialchars($bus['tipe']) ?></div>

                                    <div class="bus-features">
                                        <div class="bus-feature">
                                            <i class="bi bi-people"></i>
                                            <span><?= htmlspecialchars($bus['kapasitas']) ?> Orang</span>
                                        </div>
                                        <div class="bus-feature">
                                            <i class="bi bi-snow"></i>
                                            <span>AC Penuh</span>
                                        </div>
                                        <div class="bus-feature">
                                            <i class="bi bi-wifi"></i>
                                            <span>WiFi</span>
                                        </div>
                                    </div>

                                    <div class="bus-price">
                                        Rp <?= number_format($bus['harga_perhari'], 0, ',', '.') ?>/Hari
                                    </div>

                                    <a href="pesan-bus.php?id=<?= $bus['id'] ?>" class="btn btn-book">
                                        Pesan Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center">
                        <p class="text-muted">Belum ada bus yang tersedia saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ====== FOOTER SECTION ====== -->
    <footer class="bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row gy-4">
                <!-- Brand / About -->
                <div class="col-md-4">
                    <h4 class="fw-bold text-primary"><i class="bi bi-bus-front-fill me-2"></i>Bus-Dam</h4>
                    <p class="text-light-emphasis">
                        Solusi mudah dan cepat untuk pemesanan bus pariwisata, perjalanan, dan keperluan transportasi Anda.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-3">
                    <h5 class="fw-semibold mb-3">Menu Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-light text-decoration-none d-block mb-2">Beranda</a></li>
                        <li><a href="#about" class="text-light text-decoration-none d-block mb-2">Tentang Kami</a></li>
                        <li><a href="#buses" class="text-light text-decoration-none d-block mb-2">Daftar Bus</a></li>
                        <li><a href="#contact" class="text-light text-decoration-none d-block">Kontak</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-md-5">
                    <h5 class="fw-semibold mb-3">Hubungi Kami</h5>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Jl. Merdeka No. 45, Mojokerto, Indonesia</p>
                    <p class="mb-1"><i class="bi bi-telephone-fill text-primary me-2"></i>+62 811 0022 0101</p>
                    <p class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i>support@busdam.com</p>

                    <!-- Social Icons -->
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <hr class="border-secondary mt-4">

            <!-- Copyright -->
            <div class="text-center small text-secondary">
                &copy; <?php echo date('Y'); ?> <strong>Bus-Dam</strong>. Semua hak dilindungi.
            </div>
        </div>
    </footer>

</body>

</html>