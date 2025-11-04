<?php
session_start();
require_once 'config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ✅ Cek method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $bus_id = $_POST['bus_id'] ?? null;
    $tanggal_mulai = $_POST['tanggal_mulai'] ?? null;
    $tanggal_akhir = $_POST['tanggal_akhir'] ?? null;
    $total_harga = $_POST['total_harga'] ?? null;

    if ($bus_id && $tanggal_mulai && $tanggal_akhir && $total_harga) {
        try {
            // 🔹 Mulai transaksi
            $pdo->beginTransaction();

            // 🔹 Insert ke tabel booking
            $stmt = $pdo->prepare("
                INSERT INTO booking (user_id, bus_id, tanggal_mulai, tanggal_akhir, total_harga, status_booking) 
                VALUES (:user_id, :bus_id, :tgl_mulai, :tgl_akhir, :total_harga, 'menunggu')
            ");
            $stmt->execute([
                ':user_id' => $user_id,
                ':bus_id' => $bus_id,
                ':tgl_mulai' => $tanggal_mulai,
                ':tgl_akhir' => $tanggal_akhir,
                ':total_harga' => $total_harga
            ]);

            // 🔹 Ambil ID booking terakhir
            $booking_id = $pdo->lastInsertId();

            // 🔹 Ubah status bus menjadi "booked"
            $updateBus = $pdo->prepare("UPDATE bus SET status = 'booked' WHERE id = :bus_id");
            $updateBus->execute([':bus_id' => $bus_id]);

            // 🔹 Commit transaksi
            $pdo->commit();

            // 🔹 Redirect ke halaman sukses
            header("Location: pesan-sukses.php?id=$booking_id");
            exit;

        } catch (PDOException $e) {
            // Batalkan transaksi jika error
            $pdo->rollBack();
            die("Terjadi kesalahan: " . $e->getMessage());
        }
    } else {
        die("Data tidak lengkap.");
    }
} else {
    header("Location: pesan-bus.php");
    exit;
}
