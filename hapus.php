<?php
session_start();
include 'koneksi.php';

// Pastikan hanya admin yang bisa menghapus data
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Mengambil ID data yang mau dihapus dari URL
$id = $_GET['id'];

// Perintah SQL untuk menghapus data berdasarkan ID
$query = "DELETE FROM bahan_baku WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Jika berhasil dihapus, balik lagi ke halaman stok
    header("Location: stok.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>