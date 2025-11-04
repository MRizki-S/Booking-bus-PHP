<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
  <button class="btn" id="menu-toggle">
    <i class="bi bi-list fs-4"></i>
  </button>
  <h5 class="navbar-brand mb-0 ms-3">Dashboard Admin</h5>
  
  <div class="ms-auto d-flex align-items-center gap-3">
    <?php
      // Ambil username dari session
      $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
      $initial = strtoupper(substr($username, 0, 2));
    ?>
    <div class="user-info d-none d-md-flex align-items-center gap-2">
      <div class="user-avatar bg-primary text-white rounded-circle d-flex justify-content-center align-items-center" 
           style="width:36px; height:36px; font-weight:bold;">
        <?= htmlspecialchars($initial) ?>
      </div>
      <div>
        <small class="d-block text-muted" style="font-size: 0.75rem;">Selamat datang</small>
        <strong style="font-size: 0.9rem;"><?= htmlspecialchars($username) ?></strong>
      </div>
    </div>
    <a href="/Booking-bus/logout.php" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-box-arrow-right me-1"></i> Logout
    </a>
  </div>
</nav>
