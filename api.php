<?php
// Set header agar browser mengenali ini sebagai data JSON
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data dari tabel bahan_baku
$query = "SELECT * FROM bahan_baku";
$result = mysqli_query($conn, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Tampilkan data dalam format JSON
echo json_encode($data, JSON_PRETTY_PRINT);
?>