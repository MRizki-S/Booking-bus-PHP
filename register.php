<?php
session_start();
require 'config.php'; // koneksi PDO ke database

// ✅ Jika user sudah login, redirect langsung
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'superadmin') {
        header("Location: pages/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}


// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $no_wa = trim($_POST['no_wa']);
    $role = 'user'; // default role

    // Validasi nomor WA (hanya angka 10-15 digit)
    if (!preg_match('/^[0-9]{10,15}$/', $no_wa)) {
        $_SESSION['error'] = "Nomor WhatsApp tidak valid!";
    } else {
        try {
            // Cek apakah username/email sudah ada
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);

            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = "Username atau email sudah terdaftar!";
            } else {
                // Hash password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Insert ke database
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, no_wa, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$username, $email, $password_hash, $no_wa, $role]);

                // Redirect ke login dengan pesan sukses
                $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            }
        } catch (PDOException $e) {
            die("Terjadi kesalahan: " . $e->getMessage());
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Booking Bus</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>

<div class="card card-register">
  <div class="form-container">
    <h3 class="text-primary">Daftar Sekarang</h3>
    <p class="fst-italic">Mulai booking bus dengan mudah. Masukkan data Anda untuk membuat akun.</p>

    <?php
    // Tampilkan pesan error / success
    if(isset($_SESSION['error'])){
        echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
        unset($_SESSION['error']);
    }
    if(isset($_SESSION['success'])){
        echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
        unset($_SESSION['success']);
    }
    ?>

    <form method="POST">
      <div class="mb-1">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" placeholder="Masukan username" id="username" name="username" required>
      </div>
      <div class="mb-1">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" placeholder="contoh@gmail.com" id="email" name="email" required>
      </div>
      <div class="mb-1">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" placeholder="********" id="password" name="password" required>
      </div>
      <div class="mb-2">
        <label for="no_wa" class="form-label">Nomor WhatsApp</label>
        <input type="text" class="form-control" id="no_wa" name="no_wa" placeholder="6281234567890" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
    <p class="mt-1">Sudah punya akun? <a href="login.php">Login</a></p>
  </div>

  <div class="image-container d-none d-md-block">
    <img src="assets/img/ilustrasi-bus.jpg" alt="Ilustrasi Bus">
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
