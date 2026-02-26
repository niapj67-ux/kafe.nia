<?php
session_start();
include 'config.php';

// Menangkap data dari form
$pembeli = $_SESSION['username'];
$nama_menu = $_POST['nama_menu'];
$harga_satuan = $_POST['harga_satuan'];
$jumlah = $_POST['jumlah'];
$catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
$total_harga = $harga_satuan * $jumlah;
$tanggal = date("Y-m-d H:i:s");

// Query simpan ke database
$query = "INSERT INTO pesanan (pembeli, nama_menu, jumlah, total_harga, catatan, tanggal) 
          VALUES ('$pembeli', '$nama_menu', '$jumlah', '$total_harga', '$catatan', '$tanggal')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Pesanan Berhasil! Mohon tunggu barista kami menyiapkan kopi Anda.');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengirim pesanan. Coba lagi.');
            window.location='index.php';
          </script>";
}
?>