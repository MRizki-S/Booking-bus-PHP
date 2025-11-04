<?php
    session_start();
    require_once '../../config.php';

    // ✅ Cek login
    if (! isset($_SESSION['user_id'])) {
        header("Location: ../../login.php");
        exit;
    }

    // ✅ Ambil ID bus
    if (! isset($_GET['id'])) {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'ID bus tidak ditemukan!'];
        header("Location: index.php");
        exit;
    }

    $id = $_GET['id'];

    // ✅ Ambil data bus berdasarkan ID
    try {
        $stmt = $pdo->prepare("SELECT * FROM bus WHERE id = ?");
        $stmt->execute([$id]);
        $bus = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $bus) {
            $_SESSION['status'] = ['type' => 'error', 'message' => 'Data bus tidak ditemukan!'];
            header("Location: index.php");
            exit;
        }
    } catch (PDOException $e) {
        die("Terjadi kesalahan: " . $e->getMessage());
    }

    // 🧩 Jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_bus      = trim($_POST['nama_bus']);
        $tipe          = trim($_POST['tipe']);
        $harga_perhari = trim($_POST['harga_perhari']);
        $kapasitas     = trim($_POST['kapasitas']);
        $gambar        = $bus['gambar']; // default gambar lama

        // ✅ Upload gambar baru (jika ada)
        if (! empty($_FILES['gambar']['name'])) {
            $uploadDir     = '../../assets/uploads/';
            $filename      = uniqid() . '-' . basename($_FILES['gambar']['name']);
            $targetFile    = $uploadDir . $filename;
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($imageFileType, $allowedTypes)) {
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                    // hapus gambar lama kalau ada
                    if (! empty($bus['gambar']) && file_exists($uploadDir . $bus['gambar'])) {
                        unlink($uploadDir . $bus['gambar']);
                    }
                    $gambar = $filename;
                } else {
                    $_SESSION['status'] = ['type' => 'error', 'message' => 'Gagal mengupload gambar baru!'];
                    header("Location: index.php");
                    exit;
                }
            } else {
                $_SESSION['status'] = ['type' => 'warning', 'message' => 'Format gambar tidak didukung!'];
                header("Location: index.php");
                exit;
            }
        }

        // ✅ Update data
        try {
            $stmt = $pdo->prepare("UPDATE bus SET nama_bus = ?, tipe = ?, harga_perhari = ?, kapasitas = ?, gambar = ? WHERE id = ?");
            $stmt->execute([$nama_bus, $tipe, $harga_perhari, $kapasitas, $gambar, $id]);

            $_SESSION['status'] = ['type' => 'success', 'message' => 'Data bus berhasil diperbarui!'];
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['status'] = ['type' => 'error', 'message' => 'Gagal memperbarui data: ' . $e->getMessage()];
            header("Location: index.php");
            exit;
        }
    }

    require_once '../../layouts/_top.php';
?>

<!-- FORM EDIT BUS -->
<div class="card shadow-sm border-0">
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Bus</label>
        <input type="text" name="nama_bus" class="form-control" value="<?php echo htmlspecialchars($bus['nama_bus']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tipe</label>
        <select name="tipe" class="form-select" required>
          <option value="">Pilih tipe...</option>
          <option value="Ekonomi"                                  <?php echo $bus['tipe'] === 'Ekonomi' ? 'selected' : ''; ?>>Ekonomi</option>
          <option value="Bisnis"                                 <?php echo $bus['tipe'] === 'Bisnis' ? 'selected' : ''; ?>>Bisnis</option>
          <option value="VIP"                              <?php echo $bus['tipe'] === 'VIP' ? 'selected' : ''; ?>>VIP</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga / Hari</label>
        <input type="number" name="harga_perhari" class="form-control"
  value="<?php echo rtrim(rtrim(number_format($bus['harga_perhari'], 2, '.', ''), '0'), '.'); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" value="<?php echo htmlspecialchars($bus['kapasitas']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar Sekarang</label><br>
        <?php if (! empty($bus['gambar'])): ?>
          <img src="../../assets/uploads/<?php echo htmlspecialchars($bus['gambar']); ?>" width="120" class="rounded mb-2">
        <?php else: ?>
          <span class="text-muted">Tidak ada gambar</span>
        <?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Ganti Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php require_once '../../layouts/_bottom.php'; ?>
