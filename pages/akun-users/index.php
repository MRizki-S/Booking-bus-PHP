<?php
session_start(); // Pastikan session dimulai

require_once '../../config.php';

// ✅ Cek apakah user sudah login
if (! isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// ✅ Ambil data user dengan role 'user'
try {
    $stmt = $pdo->prepare("SELECT id, username, email, no_wa FROM users WHERE role = 'user' ORDER BY username ASC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
    $users = [];
}
require_once '../../layouts/_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Kelola Akun User</h4>
    <a href="tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah User
    </a>
</div>


<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php $no = 1;
                        foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['no_wa']); ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-danger btn-delete" data-id="<?php echo $user['id']; ?>">
                                         <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada user.</td>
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
      const userId = this.getAttribute("data-id");

      Swal.fire({
        title: "Yakin ingin menghapus user?",
        text: "Data user akan dihapus permanen!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "hapus.php?id=" + userId;
        }
      });
    });
  });
});
</script>



<?php require_once '../../layouts/_bottom.php'; ?>