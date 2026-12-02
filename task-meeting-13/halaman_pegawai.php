<?php
session_start();

// Cek apakah sudah login
if (empty($_SESSION['level'])) {
    header("location:index.php?pesan=belum_login");
    exit;
}

// Cek apakah level sesuai dengan halaman ini
if ($_SESSION['level'] != "pegawai") {
    header("location:halaman_" . $_SESSION['level'] . ".php?pesan=akses_ditolak");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pegawai - Koperasi Sejahtera Bersama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">

    <div class="header">
        <div>
            <h2>Halaman Pegawai</h2>
            <p>Koperasi Sejahtera Bersama</p>
        </div>
        <a href="logout.php" class="tombol_logout">LOGOUT</a>
    </div>

    <div class="isi">

        <?php
        if (isset($_GET['pesan']) && $_GET['pesan'] == "akses_ditolak") {
            echo "<div class='alert'>Anda tidak memiliki akses ke halaman tersebut !</div>";
        }
        ?>

        <div class="kotak">
            <h3>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?></h3>
            <p>Anda telah login sebagai <b><?php echo htmlspecialchars($_SESSION['level']); ?></b>
                dengan username <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>.</p>
            <p>Pegawai melayani anggota dan mencatat transaksi simpanan serta pinjaman setiap hari.</p>
        </div>

        <div class="kotak">
            <h3>Hak Akses Pegawai</h3>
            <table>
                <tr>
                    <th>Modul</th>
                    <th>Create</th>
                    <th>Read</th>
                    <th>Update</th>
                    <th>Delete</th>
                    <th>Keterangan</th>
                </tr>
                <tr>
                    <td>Data User</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td>Tidak memiliki akses</td>
                </tr>
                <tr>
                    <td>Data Anggota</td>
                    <td class="ya">&#10003;</td>
                    <td class="ya">&#10003;</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td>Mendaftarkan anggota baru dan melihat data anggota</td>
                </tr>
                <tr>
                    <td>Simpanan &amp; Pinjaman</td>
                    <td class="ya">&#10003;</td>
                    <td class="ya">&#10003;</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td>Mencatat setoran simpanan dan pengajuan pinjaman</td>
                </tr>
                <tr>
                    <td>Laporan</td>
                    <td class="tidak">-</td>
                    <td class="ya">&#10003;</td>
                    <td class="tidak">-</td>
                    <td class="tidak">-</td>
                    <td>Hanya melihat laporan</td>
                </tr>
            </table>
        </div>

    </div>

</body>
</html>
