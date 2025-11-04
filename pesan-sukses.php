<?php
session_start();
require_once 'config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data booking
$booking_id = $_GET['id'] ?? null;
if (!$booking_id) {
    die("Booking tidak ditemukan.");
}

try {
    $stmt = $pdo->prepare("
        SELECT b.*, 
               bus.nama_bus, 
               bus.tipe, 
               u.username
        FROM booking b
        JOIN bus ON b.bus_id = bus.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = :id
    ");
    $stmt->execute([':id' => $booking_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        die("Booking tidak ditemukan.");
    }
} catch (PDOException $e) {
    die("Terjadi kesalahan: " . $e->getMessage());
}

// ✅ Format pesan WhatsApp
$wa_number = "6289515888823"; // Nomor admin WA (ganti sesuai kebutuhan)
$wa_message = urlencode("
Halo Admin, saya *{$booking['username']}* ingin mengonfirmasi pemesanan:
Bus: {$booking['nama_bus']} ({$booking['tipe']})
Tanggal: {$booking['tanggal_mulai']} s/d {$booking['tanggal_akhir']}
Total: Rp " . number_format($booking['total_harga'], 0, ',', '.') . "

Mohon konfirmasinya ya, terima kasih
");
$wa_link = "https://wa.me/{$wa_number}?text={$wa_message}";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - Bus-Dam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container py-5 text-center">
        <div class="card shadow-sm p-4 mx-auto" style="max-width:500px;">
            <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
            <h3 class="mt-3">Pemesanan Berhasil!</h3>

            <p>
                Bus <strong><?= htmlspecialchars($booking['nama_bus']); ?></strong> 
                (<?= htmlspecialchars($booking['tipe']); ?>) telah dipesan oleh 
                <strong><?= htmlspecialchars($booking['username']); ?></strong>.
            </p>

            <p>
                <strong>Tanggal:</strong> <?= htmlspecialchars($booking['tanggal_mulai']); ?> 
                s/d <?= htmlspecialchars($booking['tanggal_akhir']); ?>
            </p>

            <p>
                <strong>Total Bayar:</strong> Rp <?= number_format($booking['total_harga'], 0, ',', '.'); ?>
            </p>

            <div class="d-grid gap-2 mt-3">
                <!-- Tombol unduh invoice -->
                <a href="pages/booking-bus/invoice.php?id=<?= $booking['id']; ?>" target="_blank" class="btn btn-primary">
                    <i class="bi bi-download me-1"></i> Unduh Invoice
                </a>

                <!-- Hubungi WA admin -->
                <a href="<?= $wa_link; ?>" target="_blank" class="btn btn-success">
                    <i class="bi bi-whatsapp me-1"></i> Hubungi Admin
                </a>
            </div>

            <a href="index.php" class="btn btn-link mt-3">Kembali ke Beranda</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
