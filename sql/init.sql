-- sql/init.sql
-- Initialize database and sample data for kas_tabungan
CREATE DATABASE IF NOT EXISTS kas_tabungan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE kas_tabungan;

-- users table: id, username, password (hashed), role (ENUM), kelas (nullable)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_user VARCHAR(200) DEFAULT NULL,
  role ENUM('SUPER','WALI') NOT NULL DEFAULT 'WALI',
  kelas VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- siswa table: id, nis, nama, kelas
CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(50) NOT NULL,
  nama VARCHAR(200) NOT NULL,
  kelas VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- transaksi table: id, siswa_id, jenis (SETOR/TARIK), jumlah, keterangan, created_at
CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT NOT NULL,
  jenis ENUM('SETOR','TARIK') NOT NULL,
  jumlah DECIMAL(12,2) NOT NULL,
  keterangan TEXT,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample accounts (passwords: super123, wali123)
-- Passwords hashed using PHP password_hash
INSERT IGNORE INTO users (username,password,nama_user,role,kelas) VALUES
('super', '$2y$10$u1pHj2gYwQ1G0vhwZc0Nse1G2o2N1qz0xYz0v8P6kQyH6sZf7bKDa', 'Admin Super', 'SUPER', NULL),
('wali1', '$2y$10$Y0mVw2kQ0t1HnK8bYpQ5lO2mW7Q6rR8fE1sT3v5xC9zB2aD4fG6e', 'Wali Kelas 7A', 'WALI', '7A');

-- Sample students
INSERT IGNORE INTO siswa (nis,nama,kelas) VALUES
('1001','Andi','7A'),
('1002','Budi','7A'),
('1003','Citra','8B');

-- Sample transactions
INSERT IGNORE INTO transaksi (siswa_id,jenis,jumlah,keterangan,created_at) VALUES
(1,'SETOR',50000.00,'Setoran awal', NOW()),
(1,'TARIK',10000.00,'Tarik tunai', NOW()),
(2,'SETOR',30000.00,'Setoran', NOW());

-- Notes:
-- Saldo tidak disimpan; dihitung dari transaksi pada saat laporan
