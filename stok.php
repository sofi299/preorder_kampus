<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$data_stok = mysqli_query($conn, "SELECT * FROM bahan_baku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Kembali ke Dashboard</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow border-0 p-4">
            <div class="d-flex justify-content-between mb-3">
                <h4>Daftar Stok Bahan Baku</h4>
                <a href="tambah_stok.php" class="btn btn-success btn-sm">+ Tambah Bahan</a>
            </div>
            
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while($row = mysqli_fetch_assoc($data_stok)) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row['nama_bahan']; ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['satuan']; ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>