CREATE DATABASE IF NOT EXISTS ci3_praktikum8;
USE ci3_praktikum8;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'admin',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(100) NOT NULL,
  article TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@gmail.com', '$2y$10$xP0xF7jQxw7ckD6gq6I6peV85PCaw4B1/ZrllPMGHzt2wBoz04EI.', 'admin');
-- Password akun di atas: 123456

INSERT INTO posts (title, author, article, image) VALUES
('Pengenalan CodeIgniter 3', 'Admin', 'CodeIgniter 3 adalah framework PHP ringan yang menggunakan konsep MVC.', NULL),
('Konsep MVC', 'Admin', 'MVC memisahkan aplikasi menjadi Model, View, dan Controller agar struktur kode lebih rapi.', NULL),
('CRUD dan Upload File', 'Admin', 'Aplikasi ini mendukung tambah, lihat, edit, hapus data, serta upload gambar dalam satu tombol Simpan.', NULL);
