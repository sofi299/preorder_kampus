<?php
session_start();
include 'koneksi.php';

// Proteksi: Cek apakah yang masuk adalah mahasiswa
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$data_stok = mysqli_query($conn, "SELECT * FROM bahan_baku");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Mahasiswa - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success mb-4 shadow">
        <div class="container">
            <span class="navbar-brand">Halo, <?= $_SESSION['username']; ?>! (Mahasiswa)</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Keluar</a>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm border-0 p-4 text-center">
            <h4 class="mb-4">Daftar Bahan Makanan Tersedia</h4>
            <table class="table table-hover">
                <thead class="table-success text-white">
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data_stok)) : ?>
                    <tr>
                        <td><strong><?= $row['nama_bahan']; ?></strong></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['satuan']; ?></td>
                        <td>
                            <a href="proses_pesan.php?nama=<?= urlencode($row['nama_bahan']); ?>" 
                               class="btn btn-primary btn-sm" 
                               onclick="return confirm('Ingin memesan <?= $row['nama_bahan']; ?>?')">Pesan</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>