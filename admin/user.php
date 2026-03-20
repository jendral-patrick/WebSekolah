<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM user WHERE id='$id'");
    header("Location: user.php");
    exit;
}

// Tambah user
if (isset($_POST['tambah'])) {
    $email = $_POST['email'];
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO user (email, password, nama_user) VALUES ('$email', '$password', '$nama')");
    header("Location: user.php");
    exit;
}

// Edit user (tanpa ubah password)
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $nama = $_POST['nama'];
    $conn->query("UPDATE user SET email='$email', nama_user='$nama' WHERE id='$id'");
    header("Location: user.php");
    exit;
}

$result = $conn->query("SELECT * FROM user ORDER BY nama_user ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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
            <a href="logout.php"> Logout</a>
        </nav>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
            <h2>👤 Data User</h2>
            <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah User</button>

            <div class="card shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Nama User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['nama_user'] ?></td>
                                <td class="text-center">
                                    <!-- Tombol Edit -->
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">✏️ Edit</button>
                                    
                                    <!-- Tombol Hapus -->
                                    <a href="user.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus user ini?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <div class="mb-3">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Nama User</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= $row['nama_user'] ?>" required>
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
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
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
