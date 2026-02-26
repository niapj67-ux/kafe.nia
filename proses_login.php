<?php
session_start();
include 'config.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$role_input = $_POST['role'];

// --- LOGIKA LOGIN ADMIN ---
if ($role_input === 'admin') {
    if ($username === 'nia123' && $password === 'nia131276') {
        $_SESSION['username'] = 'nia123';
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Gagal! Username/Password Admin salah.'); window.location='login.php';</script>";
        exit();
    }
} 

// --- LOGIKA LOGIN PELANGGAN ---
else if ($role_input === 'pelanggan') {
    // Pastikan query ini mencari role 'pelanggan' sesuai yang ada di database
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='pelanggan'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = 'pelanggan';
        header("Location: index.php"); 
        exit();
    } else {
        echo "<script>alert('Gagal! Akun tidak ditemukan.'); window.location='login.php';</script>";
        exit();
    }
}
?>