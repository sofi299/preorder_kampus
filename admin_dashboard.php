<?php
session_start();
// Proteksi: Jika bukan admin, tendang ke login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Kantin Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Admin Dashboard</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Keluar</a>
        </div>
    </nav>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-boxes fs-1 text-primary"></i>
                        <h5 class="card-title fw-bold mt-3">Kelola Stok</h5>
                        <p class="card-text small text-muted">Update jumlah stok bahan baku agar mahasiswa mendapatkan informasi akurat.</p>
                        <a href="stok.php" class="btn btn-primary w-100">Buka Menu Stok</a>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-bi-cart-check fs-1 text-success"></i>
                        <h5 class="card-title fw-bold text-success mt-3">Pesanan Masuk</h5>
                        <p class="card-text small text-muted">Pantau siapa saja mahasiswa yang sudah melakukan Pre-Order hari ini.</p>
                        <a href="daftar_pesanan.php" class="btn btn-success w-100">Buka Daftar Pesanan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>