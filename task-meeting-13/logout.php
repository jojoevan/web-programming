<?php
// Hapus semua data session lalu kembali ke halaman login
session_start();
$_SESSION = [];
session_destroy();

header("location:index.php?pesan=logout");
exit;
?>
