<?php
session_start();
require_once '../../config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// ✅ Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 🔹 Ambil data booking berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM booking WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    $_SESSION['status'] = ['type' => 'error', 'message' => 'Data booking tidak ditemukan.'];
    header("Location: index.php");
    exit;
}

// 🔹 Ambil data user
$stmtUsers = $pdo->prepare("SELECT id, username FROM users WHERE role = 'user' ORDER BY username ASC");
$stmtUsers->execute();
$users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Ambil data bus
$stmtBus = $pdo->prepare("SELECT id, nama_bus, harga_perhari FROM bus ORDER BY nama_bus ASC");
$stmtBus->execute();
$buses = $stmtBus->fetchAll(PDO::FETCH_ASSOC);

// ✅ Proses update data booking
// ✅ Proses update data booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $bus_id = $_POST['bus_id'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_akhir = $_POST['tanggal_akhir'];
    $total_harga = str_replace(['Rp', '.', ' '], '', $_POST['total_harga']);
    $status_booking = $_POST['status_booking'];

    if (empty($user_id) || empty($bus_id) || empty($tanggal_mulai) || empty($tanggal_akhir) || empty($total_harga)) {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Semua field wajib diisi!'];
        header("Location: edit.php?id=" . $id);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1️⃣ Update booking
        $stmt = $pdo->prepare("UPDATE booking 
                               SET user_id = ?, bus_id = ?, tanggal_mulai = ?, tanggal_akhir = ?, total_harga = ?, status_booking = ?
                               WHERE id = ?");
        $stmt->execute([$user_id, $bus_id, $tanggal_mulai, $tanggal_akhir, $total_harga, $status_booking, $id]);

        // 2️⃣ Ubah status bus berdasarkan status booking
        if ($status_booking === 'acc') {
            // Jika disetujui → bus jadi "booked"
            $stmtBus = $pdo->prepare("UPDATE bus SET status = 'booked' WHERE id = ?");
            $stmtBus->execute([$bus_id]);
        } elseif (in_array($status_booking, ['tolak', 'selesai'])) {
            // Jika ditolak / selesai → bus kembali "ready"
            $stmtBus = $pdo->prepare("UPDATE bus SET status = 'ready' WHERE id = ?");
            $stmtBus->execute([$bus_id]);
        }

        $pdo->commit();

        $_SESSION['status'] = ['type' => 'success', 'message' => 'Data booking berhasil diperbarui!'];
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        header("Location: edit.php?id=" . $id);
        exit;
    }
}


require_once '../../layouts/_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Edit Data Booking</h4>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="" method="POST">
            <!-- USER -->
            <div class="mb-3">
                <label class="form-label">Pilih User</label>
                <select name="user_id" id="user_id" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id']; ?>" <?= $booking['user_id'] == $user['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($user['username']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- BUS -->
            <div class="mb-3">
                <label class="form-label">Pilih Bus</label>
                <select name="bus_id" id="bus_id" class="form-select" required>
                    <option value="">-- Pilih Bus --</option>
                    <?php foreach ($buses as $bus): ?>
                        <option value="<?= $bus['id']; ?>" 
                                data-harga="<?= $bus['harga_perhari']; ?>"
                                <?= $booking['bus_id'] == $bus['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($bus['nama_bus']); ?> - Rp <?= number_format($bus['harga_perhari'], 0, ',', '.'); ?>/hari
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <!-- TANGGAL MULAI -->
                <div class="col-md-6 mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" 
                           value="<?= htmlspecialchars($booking['tanggal_mulai']); ?>" required>
                </div>

                <!-- TANGGAL AKHIR -->
                <div class="col-md-6 mb-3">
                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" 
                           value="<?= htmlspecialchars($booking['tanggal_akhir']); ?>" required>
                </div>
            </div>

            <!-- TOTAL HARGA -->
            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" name="total_harga" id="total_harga" class="form-control" 
                       value="Rp <?= number_format($booking['total_harga'], 0, ',', '.'); ?>" readonly>
            </div>

            <!-- STATUS BOOKING -->
            <div class="mb-3">
                <label class="form-label">Status Booking</label>
                <select name="status_booking" id="status_booking" class="form-select" required>
                    <option value="menunggu" <?= $booking['status_booking'] === 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="acc" <?= $booking['status_booking'] === 'acc' ? 'selected' : ''; ?>>Acc</option>
                    <option value="tolak" <?= $booking['status_booking'] === 'tolak' ? 'selected' : ''; ?>>Tolak</option>
                    <option value="selesai" <?= $booking['status_booking'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Booking</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const busSelect = document.getElementById('bus_id');
        const tglMulaiInput = document.getElementById('tanggal_mulai');
        const tglAkhirInput = document.getElementById('tanggal_akhir');
        const totalHargaInput = document.getElementById('total_harga');

        function hitungTotal() {
            const selectedBus = busSelect.options[busSelect.selectedIndex];
            const hargaPerHari = parseFloat(selectedBus.getAttribute('data-harga')) || 0;
            const tglMulai = new Date(tglMulaiInput.value);
            const tglAkhir = new Date(tglAkhirInput.value);

            if (tglMulai && tglAkhir && hargaPerHari > 0 && tglAkhir >= tglMulai) {
                const diffTime = tglAkhir - tglMulai;
                const jumlahHari = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                const total = hargaPerHari * jumlahHari;
                totalHargaInput.value = "Rp " + total.toLocaleString('id-ID');
            }
        }

        busSelect.addEventListener('change', hitungTotal);
        tglMulaiInput.addEventListener('change', hitungTotal);
        tglAkhirInput.addEventListener('change', hitungTotal);
    });
</script>

<?php require_once '../../layouts/_bottom.php'; ?>
