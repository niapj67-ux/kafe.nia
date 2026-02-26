<?php
include 'config.php';

// Mengambil data dari form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Cek apakah username sudah ada di database agar tidak ganda
$cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($cek_user) > 0) {
    // Jika username sudah ada
    echo "<script>
            alert('Username sudah terdaftar! Silahkan gunakan username lain.');
            window.location='register.php';
          </script>";
} else {
    // Menyimpan data ke database dengan role otomatis 'pelanggan'
    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'pelanggan')";
    
    if (mysqli_query($conn, $query)) {
        // JIKA BERHASIL: Muncul notifikasi dan pindah ke halaman login
        echo "<script>
                alert('Registrasi Berhasil! Data Anda telah tersimpan. Silahkan login sebagai pelanggan.');
                window.location='login.php';
              </script>";
    } else {
        // Jika ada kesalahan teknis
        echo "<script>
                alert('Gagal melakukan registrasi. Silahkan coba lagi.');
                window.location='register.php';
              </script>";
    }
}
?>