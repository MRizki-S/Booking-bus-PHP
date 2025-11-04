<?php
session_start();
require_once '../../config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// Cek ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
        $stmt->execute([$id]);

        $_SESSION['status'] = ['type' => 'success', 'message' => 'User berhasil dihapus!'];
    } catch (PDOException $e) {
        $_SESSION['status'] = ['type' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
    }
} else {
    $_SESSION['status'] = ['type' => 'warning', 'message' => 'ID user tidak valid!'];
}

// Redirect kembali ke index
header("Location: index.php");
exit;
