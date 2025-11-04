<?php
session_start();
require_once '../../config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../login.php");
  exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data bus (untuk hapus gambar)
    $stmt = $pdo->prepare("SELECT gambar FROM bus WHERE id = ?");
    $stmt->execute([$id]);
    $bus = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($bus) {
        // Hapus gambar dari folder
        if (!empty($bus['gambar'])) {
            $filePath = "../../assets/uploads/" . $bus['gambar'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus dari database
        $delete = $pdo->prepare("DELETE FROM bus WHERE id = ?");
        $delete->execute([$id]);

        $_SESSION['status'] = ['type' => 'success', 'message' => 'Bus berhasil dihapus!'];
    } else {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Data bus tidak ditemukan!'];
    }
} else {
    $_SESSION['status'] = ['type' => 'warning', 'message' => 'ID tidak valid!'];
}

header("Location: index.php");
exit;
?>
