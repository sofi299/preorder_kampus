<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_bahan'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    $harga = $_POST['harga_satuan'];

    $query = "INSERT INTO bahan_baku (nama_bahan, stok, satuan, harga_satuan) 
              VALUES ('$nama', '$stok', '$satuan', '$harga')";
    mysqli_query($conn, $query);
}

$data_stok = mysqli_query($conn, "SELECT * FROM bahan_baku");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0 p-4">
            <div class="d-flex justify-content-between mb-4">
                <h3>Manajemen Stok Bahan</h3>
                <a href="admin_dashboard.php" class="btn btn-secondary">Kembali</a>
            </div>

            <form method="POST" class="row g-3 mb-5 p-3 bg-white rounded border shadow-sm">
                <div class="col-md-3">
                    <input type="text" name="nama_bahan" class="form-control" placeholder="Nama Bahan" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="stok" class="form-control" placeholder="Stok" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="satuan" class="form-control" placeholder="Satuan" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="harga_satuan" class="form-control" placeholder="Harga Satuan" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah" class="btn btn-success w-100">Tambah</button>
                </div>
            </form>

            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data_stok)) : ?>
                    <tr>
                        <td><?= $row['nama_bahan']; ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['satuan']; ?></td>
                        <td>Rp <?= number_format($row['harga_satuan']); ?></td>
                        <td>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>