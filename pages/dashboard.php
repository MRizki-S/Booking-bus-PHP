<?php
session_start();
require_once '../config.php';

// ✅ Cek login
if (! isset($_SESSION['user_id'])) {
  header("Location: ../login.php");
  exit;
}

// Total bus
$totalBus = $pdo->query("SELECT COUNT(*) FROM bus")->fetchColumn();

// Total user
$totalUser = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Total booking bulan ini
$totalBookingBulanIni = $pdo->query("
    SELECT COUNT(*) FROM booking
    WHERE MONTH(tanggal_mulai) = MONTH(CURRENT_DATE())
    AND YEAR(tanggal_mulai) = YEAR(CURRENT_DATE())
")->fetchColumn();

// ===========================
// 📊 Data pie chart (bus per tipe)
// ===========================
$stmt = $pdo->query("
    SELECT tipe, COUNT(*) as total
    FROM bus
    GROUP BY tipe
");
$busByTipe = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===========================
// 💰 Data pendapatan per bulan (tahun ini) - hanya acc atau selesai
// ===========================
$stmt = $pdo->query("
    SELECT MONTH(tanggal_mulai) AS bulan, SUM(total_harga) AS total
    FROM booking
    WHERE YEAR(tanggal_mulai) = YEAR(CURRENT_DATE())
      AND status_booking IN ('acc', 'selesai')
    GROUP BY MONTH(tanggal_mulai)
    ORDER BY bulan ASC
");
$pendapatan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===========================
// 🧾 Ambil 5 booking terbaru - hanya acc atau selesai
// ===========================
$stmt = $pdo->query("
    SELECT b.id, u.username AS nama_user, bus.nama_bus, bus.tipe, 
           b.tanggal_mulai, b.tanggal_akhir, b.total_harga, b.status_booking
    FROM booking b
    JOIN users u ON b.user_id = u.id
    JOIN bus ON b.bus_id = bus.id
    WHERE b.status_booking IN ('acc', 'selesai')
    ORDER BY b.created_at DESC
    LIMIT 5
");
$latestBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);



require_once '../layouts/_top.php';
?>

<div class="container-fluid py-4">

  <!-- Judul -->
  <h4 class="mb-4 fw-bold">Dashboard</h4>

  <!-- Ringkasan Card -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-0 text-center">
        <div class="card-body">
          <h6 class="text-muted">Total Bus</h6>
          <h3 class="fw-bold text-primary"><?php echo $totalBus; ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0 text-center">
        <div class="card-body">
          <h6 class="text-muted">Total User</h6>
          <h3 class="fw-bold text-success"><?php echo $totalUser; ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0 text-center">
        <div class="card-body">
          <h6 class="text-muted">Booking Bulan Ini</h6>
          <h3 class="fw-bold text-info"><?php echo $totalBookingBulanIni; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="row g-3 mt-3">
    <!-- Pie Chart -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0" style="height: 320px;">
        <div class="card-header bg-white fw-semibold py-2">
          Total Bus Berdasarkan Tipe
        </div>
        <div class="card-body p-3 d-flex align-items-center justify-content-center">
          <canvas id="busPieChart" style="max-height: 220px; width:100%;"></canvas>
        </div>
      </div>
    </div>

    <!-- Bar Chart -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0" style="height: 320px;">
        <div class="card-header bg-white fw-semibold py-2">
          Total Pendapatan per Bulan (<?php echo date('Y'); ?>)
        </div>
        <div class="card-body p-3">
          <canvas id="pendapatanChart" style="max-height: 220px; width:100%;"></canvas>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white fw-semibold py-2">
      5 Booking Terbaru
    </div>
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Nama User</th>
            <th>Bus</th>
            <th>Tipe</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Akhir</th>
            <th>Total Harga</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($latestBookings) > 0): ?>
            <?php $no = 1;
            foreach ($latestBookings as $b): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($b['nama_user']); ?></td>
                <td><?= htmlspecialchars($b['nama_bus']); ?></td>
                <td><?= htmlspecialchars($b['tipe']); ?></td>
                <td><?= date('d M Y', strtotime($b['tanggal_mulai'])); ?></td>
                <td><?= date('d M Y', strtotime($b['tanggal_akhir'])); ?></td>
                <td>Rp <?= number_format($b['total_harga'], 0, ',', '.'); ?></td>
                <td>
                  <?php
                  $status = strtolower($b['status_booking']);
                  $badgeClass = match ($status) {
                    'confirmed' => 'success',
                    'pending' => 'warning text-dark',
                    'cancelled' => 'danger',
                    default => 'secondary',
                  };
                  ?>
                  <span class="badge bg-<?= $badgeClass; ?>">
                    <?= ucfirst($b['status_booking']); ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-3">
                Belum ada booking.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function() {

    // ========= PIE CHART BUS =========
    const busPieCtx = document.getElementById('busPieChart');
    const busData = {
      labels: <?php echo json_encode(array_column($busByTipe, 'tipe')); ?>,
      datasets: [{
        data: <?php echo json_encode(array_column($busByTipe, 'total')); ?>,
        backgroundColor: [
          '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
        ],
      }]
    };
    new Chart(busPieCtx, {
      type: 'pie',
      data: busData,
      options: {
        plugins: {
          legend: {
            position: 'bottom'
          },
          title: {
            display: false
          }
        }
      }
    });

    // ========= BAR CHART PENDAPATAN =========
    const pendapatanCtx = document.getElementById('pendapatanChart');
    const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    const pendapatanData = <?php echo json_encode($pendapatan); ?>;
    const dataSet = Array(12).fill(0);
    pendapatanData.forEach(item => {
      dataSet[item.bulan - 1] = item.total;
    });

    new Chart(pendapatanCtx, {
      type: 'bar',
      data: {
        labels: bulanLabels,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: dataSet,
          backgroundColor: '#1cc88a'
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => 'Rp ' + value.toLocaleString('id-ID')
            }
          }
        }
      }
    });

  });
</script>

<?php require_once '../layouts/_bottom.php'; ?>