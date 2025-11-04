<?php
session_start();
require_once 'config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 🔹 Ambil daftar pesanan user
try {
    $stmtBooking = $pdo->prepare("
        SELECT b.id, bus.nama_bus, bus.tipe, bus.gambar, 
               b.tanggal_mulai, b.tanggal_akhir, b.total_harga, b.status_booking, b.created_at
        FROM booking b
        JOIN bus ON b.bus_id = bus.id
        WHERE b.user_id = :uid
        ORDER BY b.created_at DESC
    ");
    $stmtBooking->execute(['uid' => $user_id]);
    $bookings = $stmtBooking->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $bookings = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Bus-Dam</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Gunakan style yang sama -->
    <link rel="stylesheet" href="assets/css/pesan-bus.css">
</head>
<body>

<div class="container">
    <!-- Header Top -->
    <div class="header-top">
        <div class="header-title">
            <i class="bi bi-receipt-cutoff"></i> Pesanan Saya
        </div>
        <a href="index.php" title="Kembali ke Beranda">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form Card (Diganti jadi Table Card) -->
    <div class="form-card">
        <div class="form-header">
            <h2>Daftar Pesanan Anda</h2>
        </div>

        <div class="form-body">
            <?php if (count($bookings) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>#</th>
                                <th>Bus</th>
                                <th>Tipe</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Akhir</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $i => $b): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="assets/uploads/<?= htmlspecialchars($b['gambar'] ?: '') ?>" 
                                                 alt="<?= htmlspecialchars($b['nama_bus']) ?>" 
                                                 style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px;">
                                            <div>
                                                <strong><?= htmlspecialchars($b['nama_bus']) ?></strong><br>
                                                <small class="text-muted">#<?= $b['id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($b['tipe']) ?></td>
                                    <td><?= htmlspecialchars($b['tanggal_mulai']) ?></td>
                                    <td><?= htmlspecialchars($b['tanggal_akhir']) ?></td>
                                    <td>Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php
                                            $statusClass = match($b['status_booking']) {
                                                'menunggu' => 'secondary',
                                                'acc' => 'success',
                                                'tolak' => 'danger',
                                                'selesai' => 'primary',
                                                default => 'secondary'
                                            };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= ucfirst($b['status_booking']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="pages/booking-bus/invoice.php?id=<?= $b['id'] ?>" 
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                           <i class="bi bi-download"></i> Invoice
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Belum ada pesanan yang dibuat.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
