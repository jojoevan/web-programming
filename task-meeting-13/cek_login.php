<?php
// Mengaktifkan session
session_start();

// Menghubungkan dengan koneksi
include 'koneksi.php';

// Menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Mencari user berdasarkan username (prepared statement agar aman dari SQL Injection)
$stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

// Cek apakah username ada dan password cocok dengan hash di database
if ($data && password_verify($password, $data['password'])) {

    // Level yang boleh login
    $daftar_level = ["admin", "pegawai", "pengurus"];

    if (in_array($data['level'], $daftar_level)) {
        // Buat ulang id session setelah login
        session_regenerate_id(true);

        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = $data['level'];

        // Alihkan ke halaman sesuai level
        header("location:halaman_" . $data['level'] . ".php");
        exit;
    }
}

// Username/password salah atau level tidak dikenal
header("location:index.php?pesan=gagal");
exit;
?>
