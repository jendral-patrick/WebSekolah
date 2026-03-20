<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$nama_admin = $_SESSION['admin'];

// koneksi database
require '../db.php';

// Ambil jumlah guru
$res_guru = $conn->query("SELECT COUNT(*) as total FROM guru");
$jumlah_guru = $res_guru->fetch_assoc()['total'];

// Ambil jumlah siswa
$res_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$jumlah_siswa = $res_siswa->fetch_assoc()['total'];

// Ambil jumlah user
$res_user = $conn->query("SELECT COUNT(*) as total FROM user");
$jumlah_user = $res_user->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SMK Merah Putih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: #ddd;
            text-decoration: none;
            display: block;
            padding: 10px;
        }
        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }
        .content { padding: 20px; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 sidebar d-md-block">
            <h3 class="p-3">Admin Panel</h3>
            <a href="index.php">🏠 Dashboard</a>
            <a href="guru.php">👨‍🏫 Data Guru</a>
            <a href="siswa.php">🎓 Data Siswa</a>
            <a href="user.php">👤 Data User</a>
            <a href="saran.php">📋 Saran</a>
            <a href="logout.php"> Logout</a>
        </nav>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">
            <h2 class="mb-4">Selamat Datang, <?= htmlspecialchars($nama_admin) ?> 👋</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5 class="card-title">👨‍🏫 Guru</h5>
                        <p class="card-text">Kelola data guru sekolah.</p>
                        <a href="guru.php" class="btn btn-primary">Kelola Guru</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5 class="card-title">🎓 Siswa</h5>
                        <p class="card-text">Kelola data siswa sekolah.</p>
                        <a href="siswa.php" class="btn btn-success">Kelola Siswa</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5 class="card-title">👤 User</h5>
                        <p class="card-text">Kelola akun user admin.</p>
                        <a href="user.php" class="btn btn-warning">Kelola User</a>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Data -->
            <div class="mt-5">
                <h4>📊 Ringkasan Data</h4>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card text-bg-primary shadow-sm text-center p-3">
                            <h5>Jumlah Guru</h5>
                            <h2><?= $jumlah_guru ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-bg-success shadow-sm text-center p-3">
                            <h5>Jumlah Siswa</h5>
                            <h2><?= $jumlah_siswa ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-bg-warning shadow-sm text-center p-3">
                            <h5>Jumlah User</h5>
                            <h2><?= $jumlah_user ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
