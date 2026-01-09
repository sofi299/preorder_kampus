<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari session dan URL
$username = $_SESSION['username'];
$nama_bahan = $_GET['nama'];

// Masukkan ke tabel pesanan
$query = "INSERT INTO pesanan (username, nama_bahan) VALUES ('$username', '$nama_bahan')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Berhasil memesan $nama_bahan! Admin akan segera memproses.');
            document.location.href = 'user_dashboard.php';
          </script>";
} else {
    echo "Gagal memesan: " . mysqli_error($conn);
}
?>