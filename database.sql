CREATE DATABASE IF NOT EXISTS sibel;
USE sibel;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','siswa') NOT NULL DEFAULT 'siswa'
);

CREATE TABLE informasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  jenis ENUM('beasiswa','lomba') NOT NULL,
  penyelenggara VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  deadline DATE NOT NULL
);

CREATE TABLE pendaftaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  informasi_id INT NOT NULL,
  status ENUM('menunggu','diterima','ditolak') DEFAULT 'menunggu',
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (informasi_id) REFERENCES informasi(id) ON DELETE CASCADE
);

INSERT INTO informasi (judul,jenis,penyelenggara,deskripsi,deadline) VALUES
('Beasiswa Unggulan','beasiswa','Kemendikbud','Beasiswa untuk mahasiswa berprestasi.','2026-12-31'),
('Lomba Karya Tulis Ilmiah','lomba','Universitas Lampung','LKTI tingkat nasional.','2026-11-30');
