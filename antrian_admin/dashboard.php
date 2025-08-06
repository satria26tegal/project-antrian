<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        .container {
            width: 800px;
            margin: 50px auto;
            text-align: center;
            padding: 30px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top-bar h2 {
            flex: 1;
            text-align: center;
            margin: 0;
        }

        .logout-btn {
            text-decoration: none;
            padding: 8px 16px;
            background-color: #dc3545;
            color: white;
            border-radius: 5px;
            font-weight: bold;
            order: -1;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .reset-btn {
            text-decoration: none;
            padding: 8px 16px;
            background-color: #ffc107;
            color: #000;
            border-radius: 5px;
            font-weight: bold;
        }

        .reset-btn:hover {
            background-color: #e0a800;
        }

        .antrian-section {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
            gap: 20px;
        }

        .antrian-box {
            flex: 1;
            font-size: 36px;
            font-weight: bold;
            border: 3px solid #000;
            padding: 30px;
            background-color: #f2f2f2;
            border-radius: 10px;
            position: relative;
        }

        .antrian-box.current {
            background-color: #d4edda;
            border-color: #28a745;
        }

        .antrian-box.next {
            background-color: #fff3cd;
            border-color: #ffc107;
        }

        .antrian-label {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #fff;
            padding: 5px 15px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 15px;
        }

        .current .antrian-label {
            background-color: #28a745;
            color: white;
        }

        .next .antrian-label {
            background-color: #ffc107;
            color: #000;
        }

        .nav-buttons {
            margin: 30px 0;
        }

        .nav-buttons a {
            padding: 12px 24px;
            margin: 10px;
            font-size: 16px;
            text-decoration: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            display: inline-block;
        }

        .nav-buttons a:hover {
            background-color: #0056b3;
        }

        .panggil-btn {
            padding: 15px 30px;
            margin: 20px 10px;
            font-size: 18px;
            text-decoration: none;
            background-color: #28a745;
            color: white;
            border-radius: 8px;
            display: inline-block;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .panggil-btn:hover {
            background-color: #218838;
        }

        .panggil-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        .link-box {
            margin-top: 20px;
        }

        .link-box a {
            text-decoration: none;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
        }

        .link-box a:hover {
            background-color: #218838;
        }

        .status-info {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 5px;
            font-size: 14px;
        }

        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <a href="logout.php" class="logout-btn">Logout</a>
            <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['admin']); ?>!</h2>
            <a href="reset_antrian.php" class="reset-btn">Reset Antrian</a>
        </div>

        <?php if (isset($_GET['message'])): ?>
            <div class="message <?= $_GET['type'] ?? 'success' ?>">
                <?= htmlspecialchars($_GET['message']) ?>
            </div>
        <?php endif; ?>

        <h3>Status Antrian</h3>
        
        <div class="antrian-section">
            <div class="antrian-box current">
                <div class="antrian-label">SEDANG DIPERIKSA</div>
                <?php
                include 'koneksi.php';
                $result = $conn->query("SELECT nomor FROM antrian WHERE status='dipanggil' ORDER BY id DESC LIMIT 1");
                $current = $result->fetch_assoc();
                echo $current ? $current['nomor'] : "Belum Ada";
                ?>
            </div>

            <div class="antrian-box next">
                <div class="antrian-label">BERIKUTNYA</div>
                <?php
                // Ambil antrian berikutnya (yang statusnya 'menunggu')
                $result = $conn->query("SELECT nomor FROM antrian WHERE status='menunggu' ORDER BY id ASC LIMIT 1");
                $next = $result->fetch_assoc();
                echo $next ? $next['nomor'] : "Tidak Ada";
                ?>
            </div>
        </div>

        <div class="status-info">
            <?php if ($next): ?>
                <a href="panggil_berikutnya.php" class="panggil-btn">PANGGIL ANTRIAN BERIKUTNYA</a>
            <?php else: ?>
                <button class="panggil-btn" disabled>TIDAK ADA ANTRIAN MENUNGGU</button>
            <?php endif; ?>
        </div>

        <div class="nav-buttons">
            <a href="prev.php">Antrian Sebelumnya</a>
            <a href="list_antrian.php">Lihat Daftar Antrian</a>
            <a href="next.php">Antrian Berikutnya</a>
        </div>

        <div class="status-info">
            <?php
            // Hitung total antrian
            $total_result = $conn->query("SELECT COUNT(*) as total FROM antrian");
            $total = $total_result->fetch_assoc()['total'];
            
            // Hitung antrian yang menunggu
            $waiting_result = $conn->query("SELECT COUNT(*) as waiting FROM antrian WHERE status='menunggu'");
            $waiting = $waiting_result->fetch_assoc()['waiting'];
            
            // Hitung antrian yang sudah selesai
            $finished_result = $conn->query("SELECT COUNT(*) as finished FROM antrian WHERE status='selesai'");
            $finished = $finished_result->fetch_assoc()['finished'];
            ?>
            <strong>Total Antrian:</strong> <?= $total ?> | 
            <strong>Menunggu:</strong> <?= $waiting ?> | 
            <strong>Selesai:</strong> <?= $finished ?>
        </div>
    </div>
</body>
</html>
