<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$result = $conn->query("SELECT * FROM antrian ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Antrian</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .back-link {
            display: block;
            margin-bottom: 20px;
            text-align: right;
        }

        .back-link a {
            text-decoration: none;
            color: #fff;
            background: #007BFF;
            padding: 8px 16px;
            border-radius: 5px;
        }

        .back-link a:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        @media screen and (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            td {
                border: none;
                position: relative;
                padding-left: 50%;
                margin-bottom: 10px;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                font-weight: bold;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="back-link">
            <a href="dashboard.php">← Kembali ke Dashboard</a>
        </div>

        <h2>Daftar Antrian</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Nomor Antrian</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td data-label="ID"><?= htmlspecialchars($row['id']); ?></td>
                        <td data-label="Nama"><?= htmlspecialchars($row['nama']); ?></td>
                        <td data-label="Waktu"><?= htmlspecialchars($row['waktu']); ?></td>
                        <td data-label="Status"><?= htmlspecialchars($row['status']); ?></td>
                        <td data-label="Nomor Antrian"><?= htmlspecialchars($row['nomor']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
