<?php
// db.php - Koneksi database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smk_merah_putih";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
