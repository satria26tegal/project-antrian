<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Berikutnya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 10px;
        }

        .back-button {
            float: left;
            margin-top: 20px;
            text-decoration: none;
            background-color: #ffc107;
            color: black;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .back-button:hover {
            background-color: #e0a800;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Antrian yang Menunggu</h2>

        <?php
        $result = $conn->query("SELECT nomor FROM antrian WHERE status='menunggu' ORDER BY id ASC");

        if ($result->num_rows > 0): ?>
            <table>
                <tr><th>Nomor Antrian</th></tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr><td><?= $row['nomor']; ?></td></tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>Tidak ada antrian yang menunggu.</p>
        <?php endif; ?>

        <a class="back-button" href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>
</html>
