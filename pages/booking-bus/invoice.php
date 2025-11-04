<?php
require_once '../../config.php';
require_once '../../vendor/autoload.php'; // pastikan Dompdf sudah terinstall

use Dompdf\Dompdf;
use Dompdf\Options;

// Cek apakah ada ID booking
if (!isset($_GET['id'])) {
    die('ID booking tidak ditemukan.');
}

$id = $_GET['id'];

// Ambil data booking dari database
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
    WHERE b.id = :id
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die('Data booking tidak ditemukan.');
}

// Format tanggal
$tglMulai = (new DateTime($booking['tanggal_mulai']))->format('d M Y');
$tglAkhir = (new DateTime($booking['tanggal_akhir']))->format('d M Y');
$totalHarga = number_format($booking['total_harga'], 0, ',', '.');

// Buat HTML untuk invoice
$html = "
<html>
<head>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { text-align: center; margin-bottom: 20px; }
    .header h2 { margin: 0; }
    .info { margin-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #aaa; padding: 8px; text-align: left; }
    th { background-color: #eee; }
    .total {font-weight: bold; }
    .footer { text-align: center; margin-top: 30px; font-size: 11px; color: #666; }
  </style>
</head>
<body>
  <div class='header'>
    <h2>INVOICE PEMESANAN BUS</h2>
    <small>No. Invoice: INV-" . sprintf("%05d", $booking['id']) . "</small>
  </div>

  <div class='info'>
    <strong>Nama Pemesan:</strong> {$booking['nama_user']} <br>
    <strong>Nama Bus:</strong> {$booking['nama_bus']} ({$booking['tipe']}) <br>
    <strong>Status:</strong> {$booking['status_booking']} <br>
    <strong>Tanggal Mulai:</strong> {$tglMulai} <br>
    <strong>Tanggal Akhir:</strong> {$tglAkhir}
  </div>

  <table>
    <tr>
      <th>Deskripsi</th>
      <th>Harga</th>
    </tr>
    <tr>
      <td>Sewa Bus - {$booking['nama_bus']}</td>
      <td>Rp {$totalHarga}</td>
    </tr>
    <tr>
      <td>Total</td>
      <td class='total'>Rp {$totalHarga}</td>
    </tr>
  </table>

  <div class='footer'>
    <p>Terima kasih telah menggunakan layanan kami.</p>
  </div>
</body>
</html>
";

// Konfigurasi Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Tampilkan PDF di browser
$dompdf->stream("invoice_booking_{$id}.pdf", ["Attachment" => false]);
exit;
?>
