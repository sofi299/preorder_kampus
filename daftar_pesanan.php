<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya Admin yang boleh melihat daftar pesanan
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil data pesanan dari database
$query = "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Kembali ke Dashboard</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow border-0 p-4">
            <h4 class="mb-4 text-primary">Pesanan Masuk (Pre-Order)</h4>
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>Bahan yang Dipesan</th>
                        <th>Waktu Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><strong><?= $row['username']; ?></strong></td>
                        <td><?= $row['nama_bahan']; ?></td>
                        <td><?= $row['tanggal_pesan']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
