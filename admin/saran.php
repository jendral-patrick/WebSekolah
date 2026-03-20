<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$nama_admin = $_SESSION['admin'];
require '../db.php';

// Hapus data saran
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($conn->query("DELETE FROM saran WHERE id='$id'")) {
        header("Location: saran.php?s=deleted");
        exit;
    } else {
        header("Location: saran.php?s=err");
        exit;
    }
}

$result = $conn->query("SELECT * FROM saran ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Saran - SMK Merah Putih</title>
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
            <a href="saran.php" class="fw-bold">📋 Saran</a>
            <a href="logout.php"> Logout</a>
        </nav>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">
            <h2 class="mb-4">📋 Data Saran</h2>

            <!-- Notifikasi -->
            <?php if (isset($_GET['s'])): ?>
                <?php if ($_GET['s'] === 'deleted'): ?>
                    <div class="alert alert-warning">⚠️ Data berhasil dihapus.</div>
                <?php elseif ($_GET['s'] === 'err'): ?>
                    <div class="alert alert-danger">❌ Terjadi kesalahan saat menghapus.</div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card shadow-sm rounded-4 p-3 mt-4">
                <div class="table-responsive m-2">
                    <table class="table table-hover table-bordered align-middle text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Saran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while ($row = $result->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['pesan']) ?></td>
                                    <td>
                                        <a href="saran.php?hapus=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus saran ini?')">
                                           Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
