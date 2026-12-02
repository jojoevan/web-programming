<?php
// Koneksi ke database multi_user dengan MySQLi
$koneksi = mysqli_connect("localhost", "root", "", "multi_user");

// Cek koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>
