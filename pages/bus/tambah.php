<?php
session_start();
require_once '../../config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../login.php");
  exit;
}

// 🧩 Form handling diletakkan SEBELUM require layout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bus = trim($_POST['nama_bus']);
    $tipe = trim($_POST['tipe']);
    $harga_perhari = trim($_POST['harga_perhari']);
    $kapasitas = trim($_POST['kapasitas']);
    $gambar = null;

    // Upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $uploadDir = '../../assets/uploads/';
        $filename = uniqid() . '-' . basename($_FILES['gambar']['name']);
        $targetFile = $uploadDir . $filename;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambar = $filename;
            } else {
                $_SESSION['status'] = ['type' => 'error', 'message' => 'Gagal mengupload gambar!'];
                header("Location: index.php");
                exit;
            }
        } else {
            $_SESSION['status'] = ['type' => 'warning', 'message' => 'Format gambar tidak didukung!'];
            header("Location: index.php");
            exit;
        }
    }

    // Simpan ke database
    try {
        $stmt = $pdo->prepare("INSERT INTO bus (nama_bus, tipe, harga_perhari, kapasitas, gambar, status, created_at) 
                               VALUES (?, ?, ?, ?, ?, 'ready', NOW())");
        $stmt->execute([$nama_bus, $tipe, $harga_perhari, $kapasitas, $gambar]);

        $_SESSION['status'] = ['type' => 'success', 'message' => 'Bus berhasil ditambahkan!'];
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        header("Location: index.php");
        exit;
    }
}

// 🟩 Baru setelah semua logika di atas, load tampilan
require_once '../../layouts/_top.php';
?>

<!-- FORM TAMBAH BUS -->
<div class="card shadow-sm border-0">
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Bus</label>
        <input type="text" name="nama_bus" class="form-control" placeholder="Masukan nama bus" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tipe</label>
        <select name="tipe" class="form-select" required>
          <option value="">Pilih tipe...</option>
          <option value="Ekonomi">Ekonomi</option>
          <option value="Bisnis">Bisnis</option>
          <option value="VIP">VIP</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga / Hari</label>
        <input type="number" name="harga_perhari" class="form-control" placeholder="Rp" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" placeholder="Masukan kapasitas penumpang bus" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Tambah Bus</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php require_once '../../layouts/_bottom.php'; ?>
