-- Database Login Multi User Level (Koperasi Sejahtera Bersama)
CREATE DATABASE IF NOT EXISTS multi_user;
USE multi_user;

CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level VARCHAR(20) NOT NULL
);

-- Password disimpan dalam bentuk hash (password_hash)
-- admin = admin123, pegawai = pegawai123, pengurus = pengurus123
INSERT INTO user (nama, username, password, level) VALUES
('Budi Santoso', 'admin', '$2y$10$xb0Rt2lzZlHDOwb4gnk9cOOpnHEmbyEKmmE8bn1peUch8EuTxJ3hK', 'admin'),
('Siti Aminah', 'pegawai', '$2y$10$pWlBsOr2s2QtatGKFItWZ.fHBx5B9pItymM7hOTbm5p05MQXL8ahe', 'pegawai'),
('Agus Wibowo', 'pengurus', '$2y$10$OKOmpC9fNKtewa6Fs2nkG.Q.vLvUj0zTDlq/h.0zn6wNxbuBuyj5C', 'pengurus');
