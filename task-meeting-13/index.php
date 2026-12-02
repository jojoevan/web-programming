<?php
session_start();

// Jika sudah login, langsung ke halaman sesuai level
if (!empty($_SESSION['level'])) {
    header("location:halaman_" . $_SESSION['level'] . ".php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Koperasi Sejahtera Bersama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Login Multi User Level<br><span>Koperasi Sejahtera Bersama</span></h1>

    <?php
    // Pesan dari halaman lain
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal") {
            echo "<div class='alert'>Username dan Password tidak sesuai !</div>";
        } else if ($_GET['pesan'] == "belum_login") {
            echo "<div class='alert'>Anda harus login terlebih dahulu !</div>";
        } else if ($_GET['pesan'] == "logout") {
            echo "<div class='alert alert-sukses'>Anda telah berhasil logout</div>";
        }
    }
    ?>

    <div class="kotak_login">
        <p class="tulisan_login">Silahkan login</p>

        <form action="cek_login.php" method="post">
            <label>Username</label>
            <input type="text" name="username" class="form_login" placeholder="Username .." required>

            <label>Password</label>
            <input type="password" name="password" class="form_login" placeholder="Password .." required>

            <input type="submit" class="tombol_login" value="LOGIN">
        </form>

        <p class="keterangan">Level pengguna: Admin, Pegawai, dan Pengurus</p>
    </div>

</body>
</html>
