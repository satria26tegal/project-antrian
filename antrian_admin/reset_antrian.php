<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Hapus semua antrian yang ada (baik selesai, menunggu, maupun dipanggil)
$conn->query("DELETE FROM antrian");

$message = "Antrian berhasil direset! Semua antrian telah dihapus.";
$message_type = "success";

// Redirect kembali ke dashboard dengan pesan
header("Location: dashboard.php?message=" . urlencode($message) . "&type=" . $message_type);
exit();
?> 