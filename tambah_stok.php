<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya Admin yang boleh akses
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $stok = $_POST['stok'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);

    $query = "INSERT INTO bahan_baku (nama_bahan, stok, satuan) 
              VALUES ('$nama', '$stok', '$satuan')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Bahan baru berhasil ditambahkan!');
                document.location.href = 'stok.php';
              </script>";
    } else {
        echo "Gagal menambah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <h3 class="text-center mb-4">Tambah Bahan Baku</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Bahan</label>
                            <input type="text" name="nama_bahan" class="form-control" placeholder="Contoh: Telur" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control" placeholder="kg / pcs / box" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="tambah" class="btn btn-success w-100">Simpan Bahan</button>
                            <a href="stok.php" class="btn btn-secondary w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>