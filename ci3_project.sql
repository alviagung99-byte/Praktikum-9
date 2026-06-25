-- ============================================================
-- Database: ci3_project
-- Buat database dan tabel untuk project CI3 Praktikum 8
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ci3_project`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `ci3_project`;

-- Tabel users
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `Nama`       VARCHAR(255) NOT NULL,
  `Email`      VARCHAR(255) NOT NULL UNIQUE,
  `Password`   VARCHAR(255) NOT NULL,
  `Role`       VARCHAR(50)  NOT NULL DEFAULT 'User',
  `Status`     TINYINT(1)   NOT NULL DEFAULT 1,
  `Gambar`     VARCHAR(255)          DEFAULT '',
  `created_at` DATETIME              DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME              DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh akun admin (password: admin123)
INSERT INTO `users` (`Nama`, `Email`, `Password`, `Role`, `Status`, `Gambar`) VALUES
('Administrator', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 1, '');

-- Catatan: password di atas adalah hash bcrypt dari string "password"
-- Ganti dengan password yang lebih aman setelah login pertama kali.
