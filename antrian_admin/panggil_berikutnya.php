<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Ambil antrian berikutnya yang menunggu
$result = $conn->query("SELECT id, nomor FROM antrian WHERE status='menunggu' ORDER BY id ASC LIMIT 1");
$next_queue = $result->fetch_assoc();

if ($next_queue) {
    // Update status antrian yang sedang diperiksa menjadi selesai (jika ada)
    $current_result = $conn->query("SELECT id FROM antrian WHERE status='dipanggil' ORDER BY id DESC LIMIT 1");
    $current = $current_result->fetch_assoc();
    
    if ($current) {
        $conn->query("UPDATE antrian SET status='selesai' WHERE id=" . $current['id']);
    }
    
    // Panggil antrian berikutnya
    $conn->query("UPDATE antrian SET status='dipanggil' WHERE id=" . $next_queue['id']);
    
    $message = "Antrian nomor " . $next_queue['nomor'] . " telah dipanggil!";
    $message_type = "success";
} else {
    $message = "Tidak ada antrian yang menunggu.";
    $message_type = "warning";
}

// Redirect kembali ke dashboard dengan pesan
header("Location: dashboard.php?message=" . urlencode($message) . "&type=" . $message_type);
exit();
?> 