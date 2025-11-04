<?php
session_start();
require 'config.php';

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
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Ambil user berdasarkan email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // login sukses
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect berdasarkan role
            if($user['role'] === 'superadmin') {
                header("Location: pages/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "Email atau password salah!";
            header("Location: login.php");
            exit;
        }

    } catch (PDOException $e) {
        die("Terjadi kesalahan: " . $e->getMessage());
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Booking Bus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>

<div class="card card-register">
  <div class="form-container">
    <h3 class="text-primary">Login</h3>
    <p class="fst-italic">Masuk ke akun Anda dan mulai jelajahi dunia</p>

    <?php
    // Tampilkan pesan error / success dari session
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
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" placeholder="contoh@gmail.com" id="email" name="email" required>
      </div>
      <div class="mb-1">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="********" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="mt-1">Tidak memiliki akun? <a href="register.php">Register</a></p>
  </div>

  <div class="image-container d-none d-md-block">
    <img src="assets/img/ilustrasi-bus.jpg" alt="Ilustrasi Bus">
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
