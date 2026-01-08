<?php
session_start();
include 'koneksi.php';

// Cek apakah sudah login dan rolenya adalah mahasiswa
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$data_stok = mysqli_query($conn, "SELECT * FROM bahan_baku");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Panel Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success mb-4 shadow">
        <div class="container">
            <span class="navbar-brand">Halo, <?= $_SESSION['username']; ?>! (Panel Mahasiswa)</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Keluar</a>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-4">Daftar Bahan Makanan Tersedia</h4>
            <table class="table table-hover">
                <thead class="table-success">
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data_stok)) : ?>
                    <tr>
                        <td><strong><?= $row['nama_bahan']; ?></strong></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['satuan']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>