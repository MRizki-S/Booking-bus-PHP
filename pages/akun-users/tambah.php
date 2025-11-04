<?php
session_start();
require_once '../../config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// 🧩 Proses form SEBELUM load layout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $no_wa    = trim($_POST['no_wa']);
    $password = trim($_POST['password']);

    // Validasi sederhana
    if (empty($username) || empty($email) || empty($no_wa) || empty($password)) {
        $_SESSION['status'] = [
            'type' => 'error',
            'message' => 'Semua field harus diisi!'
        ];
        header("Location: tambah.php");
        exit;
    }

    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Insert ke database
        $stmt = $pdo->prepare("INSERT INTO users (username, email, no_wa, password, role, created_at) 
                               VALUES (?, ?, ?, ?, 'user', NOW())");
        $stmt->execute([$username, $email, $no_wa, $passwordHash]);

        $_SESSION['status'] = [
            'type' => 'success',
            'message' => 'Akun user berhasil ditambahkan!'
        ];
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['status'] = [
            'type' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ];
        header("Location: tambah.php");
        exit;
    }
}

// 🟩 Load tampilan setelah logika di atas
require_once '../../layouts/_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">Tambah Akun User</h4>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukan username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="user@contoh.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_wa" class="form-control" placeholder="62" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-primary">Tambah User</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once '../../layouts/_bottom.php'; ?>
