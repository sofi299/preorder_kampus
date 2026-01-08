<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $pass = $_POST['pass'];

    $query = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password (aman untuk hash password_hash)
        if (password_verify($pass, $row['password']) || $pass === $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // SESUAIKAN DENGAN DATABASE KAMU
            if ($row['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else if ($row['role'] === 'mahasiswa') {
                header("Location: user_dashboard.php");
            }
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container border p-4 bg-white shadow-sm rounded" style="max-width: 400px;">
        <h3 class="text-center mb-4">Login</h3>
        <?php if(isset($error)) : ?>
            <div class="alert alert-danger text-center p-2">Gagal Login! Periksa kembali.</div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="user" class="form-control mb-3" placeholder="Username" required autocomplete="off">
            <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
</body>
</html>