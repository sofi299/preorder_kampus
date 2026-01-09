<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya Admin yang boleh akses
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}
$id = $_GET['id'];

// 2. Ambil data lama bahan baku berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id = $id");
$row = mysqli_fetch_assoc($result);

// 3. Jika tombol Simpan Perubahan diklik
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $stok = $_POST['stok'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);

    $query = "UPDATE bahan_baku SET 
                nama_bahan = '$nama', 
                stok = '$stok', 
                satuan = '$satuan' 
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                document.location.href = 'stok.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <h3 class="text-center mb-4">Edit Bahan Baku</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Bahan</label>
                            <input type="text" name="nama_bahan" class="form-control" value="<?= $row['nama_bahan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control" value="<?= $row['satuan']; ?>" required placeholder="misal: kg, pcs, box">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
                            <a href="stok.php" class="btn btn-secondary w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>