<?php
session_start();
// Cek apakah user sudah login dan apakah rolenya admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pre-Order Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Panel Admin Kantin</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
        </div>
    </nav>

    <div class="container">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
            <div class="container-fluid py-2">
                <h1 class="display-6 fw-bold">Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
                <p class="col-md-8 fs-5 text-muted">Di sini kamu bisa mengelola stok bahan makanan dan melihat pesanan mahasiswa.</p>
                <hr>
                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title text-primary">Kelola Stok</h5>
                                <p class="card-text small">Tambah atau update bahan baku.</p>
                                <a href="stok.php" class="btn btn-primary btn-sm w-100">Buka</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>