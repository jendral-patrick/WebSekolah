<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus siswa
if (isset($_GET['hapus'])) {
    $NIS = $_GET['hapus'];
    $conn->query("DELETE FROM siswa WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

// Tambah siswa
if (isset($_POST['tambah'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("INSERT INTO siswa (NIS, nama, kelas) VALUES ('$NIS','$nama','$kelas')");
    header("Location: siswa.php");
    exit;
}

// Edit siswa
if (isset($_POST['edit'])) {
    $oldNIS = $_POST['oldNIS']; // simpan NIS lama
    $NIS = $_POST['NIS'];       // NIS baru (bisa sama atau beda)
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $conn->query("UPDATE siswa SET NIS='$NIS', nama='$nama', kelas='$kelas' WHERE NIS='$oldNIS'");
    header("Location: siswa.php");
    exit;
}

// --- Fitur Pencarian ---
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $result = $conn->query("SELECT * FROM siswa 
                            WHERE NIS LIKE '%$search%' 
                               OR nama LIKE '%$search%' 
                               OR kelas LIKE '%$search%'
                            ORDER BY nama ASC");
} else {
    $result = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Admin</title>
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
        .card { border-radius: 15px; }
    </style>
</head>
<body class="bg-light">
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
            <a href="logout.php">Logout</a>
        </nav>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
            <h2>🎓 Data Siswa</h2>

            <!-- Tombol Tambah -->
            <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Siswa</button>

            <!-- Form Pencarian -->
            <form method="get" class="mb-4 d-flex" style="max-width: 400px;">
                <input type="text" name="search" class="form-control me-2" 
                       placeholder="Cari siswa berdasarkan NIS, nama, atau kelas..." 
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
            </form>

            <div class="card shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <?php 
                                    $modal_id = "editModal_" . preg_replace('/[^a-zA-Z0-9]/', '_', $row['NIS']); 
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['NIS']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                                    <td class="text-center">
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>

                                        <!-- Tombol Hapus -->
                                        <a href="siswa.php?hapus=<?= urlencode($row['NIS']) ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="<?= $modal_id ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="post">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Siswa</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- NIS lama disimpan hidden -->
                                                    <input type="hidden" name="oldNIS" value="<?= htmlspecialchars($row['NIS']) ?>">

                                                    <div class="mb-3">
                                                        <label>NIS</label>
                                                        <input type="text" name="NIS" class="form-control" value="<?= htmlspecialchars($row['NIS']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Nama</label>
                                                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Kelas</label>
                                                        <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($row['kelas']) ?>" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada data ditemukan.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIS</label>
                        <input type="text" name="NIS" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
