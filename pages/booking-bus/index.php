<?php
session_start();
require_once '../../config.php';

// ✅ Cek apakah user sudah login
if (! isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// ✅ Ambil data booking dari database
try {
    $sql = "
        SELECT
            b.id,
            u.username AS nama_user,
            bs.nama_bus,
            bs.tipe,
            b.tanggal_mulai,
            b.tanggal_akhir,
            b.total_harga,
            b.status_booking
        FROM booking b
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN bus bs ON b.bus_id = bs.id
        ORDER BY b.created_at DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
    $bookings = [];
}

require_once '../../layouts/_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Data Booking</h4>
    <a href="tambah-booking.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Booking
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th style="width: 180px;">Nama Bus</th>
                        <th>Tipe</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Akhir</th>
                        <th style="width: 180px;">Total Harga</th>
                        <th>Invoice</th>
                        <th>Status</th>
                        <th class="text-center" style="width:px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) > 0): ?>
                        <?php $no = 1;
                        foreach ($bookings as $booking): ?>
                            <?php
                            $tglMulai = (new DateTime($booking['tanggal_mulai']))->format('d M Y');
                            $tglAkhir = (new DateTime($booking['tanggal_akhir']))->format('d M Y');
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_user']); ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_bus']); ?></td>
                                <td><?php echo htmlspecialchars($booking['tipe']); ?></td>
                                <td><?php echo $tglMulai; ?></td>
                                <td><?php echo $tglAkhir; ?></td>
                                <td>Rp <?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="invoice.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info d-flex gap-1" target="_blank">
                                        <i class="bi bi-receipt"></i> Invoice
                                    </a>
                                </td>
                                <td>
                                    <?php if ($booking['status_booking'] === 'acc'): ?>
                                        <span class="badge bg-success">Confirmed</span>
                                    <?php elseif ($booking['status_booking'] === 'menunggu'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($booking['status_booking'] === 'tolak'): ?>
                                        <span class="badge bg-danger">Cancelled</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($booking['status_booking']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group gap-2" role="group">
                                        <a href="edit.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-sm btn-danger btn-delete" data-id="<?php echo $booking['id']; ?>"> <i class="bi bi-trash"></i></a>
                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data booking.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SweetAlert Hapus -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const deleteButtons = document.querySelectorAll(".btn-delete");
        deleteButtons.forEach(btn => {
            btn.addEventListener("click", function(e) {
                e.preventDefault();
                const bookingId = this.getAttribute("data-id");

                Swal.fire({
                    title: "Yakin ingin menghapus booking ini?",
                    text: "Data akan dihapus permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "hapus.php?id=" + bookingId;
                    }
                });
            });
        });
    });
</script>

<?php require_once '../../layouts/_bottom.php'; ?>