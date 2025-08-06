<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Hash password dengan SHA2(256)
$password_hashed = hash('sha256', $password);

$sql = "SELECT * FROM admins WHERE username='$username' AND password='$password_hashed'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
} else {
    echo "Login gagal. <a href='login.php'>Coba lagi</a>";
}
?>
