CREATE DATABASE IF NOT EXISTS ci3_praktikum9;
USE ci3_praktikum9;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(100) NOT NULL DEFAULT 'Anonymous',
  article TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@gmail.com', '$2y$10$xP0xF7jQxw7ckD6gq6I6peV85PCaw4B1/ZrllPMGHzt2wBoz04EI.', 'admin');
-- Password: 123456

INSERT INTO posts (title, author, article, image) VALUES
('Pengenalan CodeIgniter 3', 'Admin', 'CodeIgniter 3 adalah framework PHP ringan yang menggunakan konsep MVC.', NULL),
('Konsep HMVC', 'Admin', 'HMVC membuat setiap fitur memiliki controller, model, dan view sendiri di dalam folder modules.', NULL),
('REST API dan AJAX', 'Admin', 'REST API mengirim data JSON, sedangkan AJAX mengambil atau mengirim data tanpa refresh halaman.', NULL);
