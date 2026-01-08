<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
} else {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
}
exit;
