<?php
session_start();
require_once '../../config.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// ✅ Pastikan ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['status'] = ['type' => 'error', 'message' => 'ID booking tidak valid!'];
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    // Cek dulu apakah data ada
    $stmt = $pdo->prepare("SELECT id FROM booking WHERE id = ?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Data booking tidak ditemukan!'];
        header("Location: index.php");
        exit;
    }

    // Hapus data
    $delete = $pdo->prepare("DELETE FROM booking WHERE id = ?");
    $delete->execute([$id]);

    $_SESSION['status'] = ['type' => 'success', 'message' => 'Data booking berhasil dihapus!'];
    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    $_SESSION['status'] = ['type' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
    header("Location: index.php");
    exit;
}
?>
