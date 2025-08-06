<?php
include 'koneksi.php';

// Ambil data dari form (misalnya nama)
$nama = $_POST['nama'];

// Ambil nomor antrian terakhir
$result = $conn->query("SELECT MAX(nomor) as max_nomor FROM antrian");
$data = $result->fetch_assoc();
$next_nomor = ($data['max_nomor'] ?? 0) + 1;

// Masukkan data ke tabel antrian
$stmt = $conn->prepare("INSERT INTO antrian (nama, nomor, waktu, status) VALUES (?, ?, NOW(), 'menunggu')");
$stmt->bind_param("si", $nama, $next_nomor);

if ($stmt->execute()) {
    echo "Antrian berhasil ditambahkan dengan nomor: " . $next_nomor;
} else {
    echo "Gagal menambahkan antrian: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
