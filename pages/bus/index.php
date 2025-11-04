<?php
    session_start(); // Pastikan session dimulai sebelum apapun

    require_once '../../config.php';

    // ✅ Cek apakah user sudah login
    if (! isset($_SESSION['user_id'])) {
        header("Location: ../../login.php");
        exit;
    }

    require_once '../../layouts/_top.php';

    // ✅ Ambil data bus dengan PDO
    try {
        $stmt  = $pdo->query("SELECT * FROM bus ORDER BY created_at DESC");
        $buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
        $buses = [];
    }
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="page-title mb-0">Kelola Data Bus</h4>
  <a href="tambah.php" class="btn btn-primary">
    <i class="bi bi-plus-circle me-1"></i> Tambah Bus
  </a>
</div>


<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Bus</th>
            <th>Tipe</th>
            <th>Harga / Hari</th>
            <th>Kapasitas</th>
            <th>Status</th>
            <th style="width:130px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($buses) > 0): ?>
            <?php $no = 1;foreach ($buses as $bus): ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td>
                  <?php if (! empty($bus['gambar'])): ?>
                    <img src="../../assets/uploads/<?php echo htmlspecialchars($bus['gambar']); ?>"
                         class="rounded" width="60" height="40" style="object-fit:cover;">
                  <?php else: ?>
                    <span class="text-muted">Tidak ada</span>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($bus['nama_bus']); ?></td>
                <td><?php echo htmlspecialchars($bus['tipe']); ?></td>
                <td>Rp                       <?php echo number_format($bus['harga_perhari'], 0, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($bus['kapasitas']); ?></td>
                <td>
                  <?php if ($bus['status'] === 'ready'): ?>
                    <span class="badge bg-success">Ready</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Booked</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="edit.php?id=<?php echo $bus['id']; ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="#"
                  class="btn btn-sm btn-danger btn-delete"
                  data-id="<?php echo $bus['id']; ?>">
                  <i class="bi bi-trash"></i>
                </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-4">Belum ada data bus.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const deleteButtons = document.querySelectorAll(".btn-delete");

  deleteButtons.forEach(btn => {
    btn.addEventListener("click", function(e) {
      e.preventDefault();
      const busId = this.getAttribute("data-id");

      Swal.fire({
        title: "Yakin ingin menghapus?",
        text: "Data bus akan dihapus permanen!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "hapus.php?id=" + busId;
        }
      });
    });
  });
});
</script>


<?php require_once '../../layouts/_bottom.php'; ?>
