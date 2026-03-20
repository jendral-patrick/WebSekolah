<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus data guru
if (isset($_GET['hapus'])) {
    $NIP = $_GET['hapus'];
    $conn->query("DELETE FROM guru WHERE NIP='$NIP'");
    header("Location: guru.php");
    exit;
}

// Tambah data guru
if (isset($_POST['tambah'])) {
    $NIP = $_POST['NIP'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $conn->query("INSERT INTO guru (NIP, nama, jabatan) VALUES ('$NIP', '$nama', '$jabatan')");
    header("Location: guru.php");
    exit;
}

// Edit data guru
if (isset($_POST['edit'])) {
    $NIP_lama = $_POST['NIP_lama'];
    $NIP_baru = $_POST['NIP_baru'];
    $nama     = $_POST['nama'];
    $jabatan  = $_POST['jabatan'];

    $conn->query("UPDATE guru 
                  SET NIP='$NIP_baru', nama='$nama', jabatan='$jabatan' 
                  WHERE NIP='$NIP_lama'");
    header("Location: guru.php");
    exit;
}

// --- Fitur Pencarian ---
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $result = $conn->query("SELECT * FROM guru 
                            WHERE NIP LIKE '%$search%' 
                               OR nama LIKE '%$search%' 
                               OR jabatan LIKE '%$search%'
                            ORDER BY nama ASC");
} else {
    $result = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru - Admin</title>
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
        .sidebar a:hover { background: #495057; color: #fff; }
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
            <a href="logout.php">Logout</a>
        </nav>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">
            <h2 class="mb-4">👨‍🏫 Data Guru</h2>

            <!-- Tombol Tambah -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Guru</button>

            <!-- Form Pencarian -->
            <form method="get" class="mb-4 d-flex" style="max-width: 400px;">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari guru berdasarkan NIP, nama, atau jabatan..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
            </form>

            <!-- Tabel Data Guru -->
            <div class="card shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <?php $modal_id = "editModal_" . preg_replace('/[^a-zA-Z0-9]/', '_', $row['NIP']); ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['NIP']) ?></td>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>
                                            <a href="guru.php?hapus=<?= urlencode($row['NIP']) ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="<?= $modal_id ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Guru</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="NIP_lama" value="<?= htmlspecialchars($row['NIP']) ?>">
                                                        <div class="mb-3">
                                                            <label>NIP</label>
                                                            <input type="text" name="NIP_baru" class="form-control" value="<?= htmlspecialchars($row['NIP']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Nama</label>
                                                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Jabatan</label>
                                                            <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($row['jabatan']) ?>" required>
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
                    <h5 class="modal-title">Tambah Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIP</label>
                        <input type="text" name="NIP" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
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
