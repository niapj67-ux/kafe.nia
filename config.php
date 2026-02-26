<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cafe_nia";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>