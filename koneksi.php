<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "jewepe_inventory";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// optional: kalau mau cek berhasil (hapus nanti kalau sudah aman)
// echo "Koneksi berhasil";
?>