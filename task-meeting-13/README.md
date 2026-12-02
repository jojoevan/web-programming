# Login Multi User Level: Koperasi Sejahtera Bersama (PHP & MySQLi)

Tugas ini dikerjakan dari materi [PHP - Manajemen User](https://fajarbaskoro.blogspot.com/2021/12/php-manajemen-user.html), dengan acuan tutorial [Membuat Login Multi User Level Dengan PHP dan MySQLi](https://www.malasngoding.com/membuat-login-multi-user-level-dengan-php-dan-mysqli/). Aplikasinya memakai satu form login untuk tiga level pengguna, yaitu **admin**, **pegawai**, dan **pengurus**. Setelah login, setiap pengguna diarahkan ke halaman sesuai levelnya. Tema yang dipakai adalah koperasi.

Teknologi yang dipakai adalah PHP (MySQLi prosedural) dan MySQL. Tampilan login mengikuti gaya tutorial, dan halaman dashboard memakai `style.css` yang sama.

## Struktur File

```
multi_user.sql         Script database multi_user, tabel user, dan 3 akun contoh
koneksi.php            Koneksi ke database dengan MySQLi
index.php              Form login dan pesan (gagal, belum login, logout)
style.css              Tampilan halaman login dan dashboard
cek_login.php          Memeriksa username & password, lalu mengarahkan sesuai level
halaman_admin.php      Halaman khusus admin
halaman_pegawai.php    Halaman khusus pegawai
halaman_pengurus.php   Halaman khusus pengurus
logout.php             Menghapus session dan kembali ke halaman login
screenshots/           Screenshot hasil akhir (desktop)
```

## Cara Menjalankan

1. Jalankan Apache dan MySQL di XAMPP.
2. Salin folder `task-meeting-13` ke `htdocs`.
3. Buka phpMyAdmin, lalu import file `multi_user.sql`.
4. Jika user/password MySQL berbeda dari `root` tanpa password, ubah di `koneksi.php`.
5. Buka `http://localhost/task-meeting-13/` di browser.

## Akun Contoh

| Level | Nama | Username | Password |
|---|---|---|---|
| Admin | Budi Santoso | `admin` | `admin123` |
| Pegawai | Siti Aminah | `pegawai` | `pegawai123` |
| Pengurus | Agus Wibowo | `pengurus` | `pengurus123` |

## Tabel `user`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key, auto increment |
| nama | VARCHAR(255) | Nama pengguna |
| username | VARCHAR(255) | Unik, dipakai untuk login |
| password | VARCHAR(255) | Hash dari `password_hash()` |
| level | VARCHAR(20) | `admin`, `pegawai`, atau `pengurus` |

## Hak Akses per Level

Setiap halaman menampilkan tabel hak akses (CRUD) untuk level tersebut. Tabel ini hanya sebagai keterangan dan modulnya belum dibuat.

| Modul | Admin | Pegawai | Pengurus |
|---|---|---|---|
| Data User | CRUD | - | R |
| Data Anggota | CRUD | CR | R |
| Simpanan & Pinjaman | CRUD | CR | RU (persetujuan pinjaman) |
| Laporan | CRUD | R | R |

## Keamanan

Bagian keamanan ini adalah tambahan dari tutorial:

- Password disimpan sebagai hash dengan `password_hash()` dan dicek dengan `password_verify()`.
- Query login memakai prepared statement MySQLi (`mysqli_prepare`), sehingga aman dari SQL injection.
- ID session dibuat ulang setelah login (`session_regenerate_id`).
- Setiap halaman mengecek **login** dan **level**. Halaman yang dibuka tanpa login diarahkan ke form login. Jika pengguna membuka halaman level lain lewat URL (misalnya pegawai membuka `halaman_admin.php`), ia dikembalikan ke halamannya sendiri dengan pesan "Anda tidak memiliki akses".
- Data dari session ditampilkan dengan `htmlspecialchars()`.
- Logout mengosongkan `$_SESSION` lalu menjalankan `session_destroy()`.

## Screenshot

| Login | Login Gagal | Belum Login |
|---|---|---|
| ![Login](screenshots/login.png) | ![Login Gagal](screenshots/login-gagal.png) | ![Belum Login](screenshots/belum-login.png) |

| Halaman Admin | Halaman Pegawai | Halaman Pengurus |
|---|---|---|
| ![Halaman Admin](screenshots/halaman-admin.png) | ![Halaman Pegawai](screenshots/halaman-pegawai.png) | ![Halaman Pengurus](screenshots/halaman-pengurus.png) |

| Akses Ditolak (Pegawai membuka Halaman Admin) | Logout |
|---|---|
| ![Akses Ditolak](screenshots/akses-ditolak.png) | ![Logout](screenshots/logout.png) |

## Catatan

- Tampilan dibuat untuk desktop.
- Aplikasi ini memakai PHP dan MySQL, jadi tidak bisa dibuka lewat GitHub Pages. Jalankan di server lokal seperti XAMPP.
