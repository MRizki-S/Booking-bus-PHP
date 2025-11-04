<?php
session_start();
require_once 'config.php';

// ✅ Cek login
if (! isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 🔹 Ambil data bus yang status ready
try {
    $stmtBus = $pdo->prepare("SELECT id, nama_bus, harga_perhari FROM bus WHERE status = 'ready' ORDER BY nama_bus ASC");
    $stmtBus->execute();
    $buses = $stmtBus->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $buses = [];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Bus - Bus-Dam</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/pesan-bus.css">
</head>

<body>

    <div class="container container-pesan">
        <!-- Header Top -->
        <div class="header-top">
            <div class="header-title">
                <i class="bi bi-bus-front-fill"></i> Pesan Bus
            </div>
            <a href="index.php" title="Kembali ke Beranda">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <div class="form-header">
                <h2>Isi Data Pemesanan</h2>
            </div>

            <div class="form-body">
                <form action="proses-pesan-bus.php" method="POST" id="formPesan">

                    <!-- Pilih Bus -->
                    <div class="form-group-custom">
                        <label for="bus_id">Pilih Bus</label>
                        <select name="bus_id" id="bus_id" class="form-control-custom" required>
                            <option value="">-- Pilih Bus --</option>
                            <?php foreach ($buses as $bus): ?>
                                <option value="<?php echo $bus['id']; ?>" data-harga="<?php echo $bus['harga_perhari']; ?>">
                                    <?php echo htmlspecialchars($bus['nama_bus']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="info-text" id="hargaInfo">Harga dimulai dari Rp -</div>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-group-custom">
                        <label>Tanggal Perjalanan</label>
                        <div class="date-row">
                            <div>
                                <small style="color: #999; font-weight: 600; display: block; margin-bottom: 0.3rem;">Berangkat</small>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control-custom" required>
                            </div>
                            <div>
                                <small style="color: #999; font-weight: 600; display: block; margin-bottom: 0.3rem;">Pulang</small>
                                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control-custom" required>
                            </div>
                        </div>
                    </div>

                    <!-- Total Harga -->
                    <div class="price-card">
                        <div class="price-label">Total Biaya</div>
                        <div class="price-value" id="totalHargaDisplay">Rp -</div>
                        <input type="hidden" id="total_harga" name="total_harga">
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="button" class="btn-action btn-batal" onclick="window.location.href='index.php'">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>

                        <button type="button" class="btn-action btn-secondary" onclick="window.location.href='pesanan-saya.php'">
                            <i class="bi bi-list-check me-1"></i> Pesanan Saya
                        </button>

                        <button type="submit" class="btn-action btn-pesan" id="btnPesan" disabled>
                            <i class="bi bi-check-circle me-1"></i> Pesan Sekarang
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const busSelect = document.getElementById('bus_id');
            const tglMulai = document.getElementById('tanggal_mulai');
            const tglAkhir = document.getElementById('tanggal_akhir');
            const totalHargaDisplay = document.getElementById('totalHargaDisplay');
            const totalHargaInput = document.getElementById('total_harga');
            const hargaInfo = document.getElementById('hargaInfo');
            const btnPesan = document.getElementById('btnPesan');

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            tglMulai.setAttribute('min', today);
            tglAkhir.setAttribute('min', today);

            // Update harga info
            busSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;

                if (harga > 0) {
                    hargaInfo.textContent = `Rp ${harga.toLocaleString('id-ID')}/hari`;
                } else {
                    hargaInfo.textContent = 'Harga dimulai dari Rp -';
                }

                hitungTotal();
            });

            // Update tglAkhir minimum
            tglMulai.addEventListener('change', function() {
                tglAkhir.setAttribute('min', this.value);
                if (new Date(tglAkhir.value) < new Date(this.value)) {
                    tglAkhir.value = '';
                }
                hitungTotal();
            });

            tglAkhir.addEventListener('change', hitungTotal);

            function hitungTotal() {
                const selectedOption = busSelect.options[busSelect.selectedIndex];
                const hargaPerHari = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
                const mulai = new Date(tglMulai.value);
                const akhir = new Date(tglAkhir.value);

                if (mulai && akhir && hargaPerHari > 0 && akhir >= mulai) {
                    const diffTime = akhir - mulai;
                    const jumlahHari = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    const totalHarga = hargaPerHari * jumlahHari;

                    totalHargaDisplay.textContent = `Rp ${totalHarga.toLocaleString('id-ID')}`;
                    totalHargaInput.value = totalHarga;
                    btnPesan.disabled = false;
                } else {
                    totalHargaDisplay.textContent = 'Rp -';
                    totalHargaInput.value = '';
                    btnPesan.disabled = true;
                }
            }
        });
    </script>

</body>

</html>