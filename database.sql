-- Database untuk Praktikum 9: CodeIgniter 3 + HMVC + REST API + CRUD AJAX
-- Buat database
CREATE DATABASE IF NOT EXISTS `ci3_praktikum9` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ci3_praktikum9`;

-- --------------------------------------------------------
-- Struktur tabel `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Nama` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` varchar(50) NOT NULL DEFAULT 'user',
  `Status` tinyint(1) NOT NULL DEFAULT 1,
  `Gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal users (password: 123456)
INSERT INTO `users` (`id`, `Nama`, `Email`, `Password`, `Role`, `Status`, `Gambar`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NULL, NOW(), NOW()),
(2, 'Regular User', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 1, NULL, NOW(), NOW());

-- --------------------------------------------------------
-- Struktur tabel `posts`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `article` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal posts
INSERT INTO `posts` (`id`, `title`, `author`, `article`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Pengenalan CodeIgniter 3', 'John Doe', 'CodeIgniter 3 adalah framework PHP yang powerful dan ringan untuk membangun aplikasi web dinamis. Framework ini menggunakan pola arsitektur Model-View-Controller (MVC) yang memisahkan logika bisnis dari presentasi.\n\nKeuntungan menggunakan CodeIgniter:\n1. Mudah dipelajari dan digunakan\n2. Dokumentasi lengkap\n3. Performa cepat\n4. Komunitas besar\n5. Fleksibel dan dapat dikustomisasi', NULL, NOW(), NOW()),
(2, 'HMVC di CodeIgniter 3', 'Jane Smith', 'Hierarchical Model-View-Controller (HMVC) adalah ekstensi dari pola MVC tradisional. HMVC memungkinkan kita untuk membuat modul yang modular, reusable, dan mudah dimaintain.\n\nKeuntungan HMVC:\n- Struktur kode lebih terorganisir\n- Module dapat digunakan ulang\n- Pengembangan parallel lebih mudah\n- Maintenance lebih sederhana\n- Testing lebih mudah dilakukan', NULL, NOW(), NOW()),
(3, 'REST API dengan CodeIgniter 3', 'Bob Johnson', 'REST API (Representational State Transfer Application Programming Interface) adalah standar arsitektur untuk membangun web service yang scalable dan maintainable.\n\nDalam praktikum ini kita belajar:\n1. Membuat endpoint API (GET, POST, PUT, DELETE)\n2. Autentikasi dengan JWT Token\n3. Validasi input data\n4. Response dengan format JSON\n5. Error handling yang proper', NULL, NOW(), NOW()),
(4, 'CRUD AJAX Tanpa Refresh', 'Alice Brown', 'CRUD AJAX memungkinkan kita melakukan operasi Create, Read, Update, Delete tanpa perlu refresh halaman. Ini memberikan user experience yang lebih baik dan performa yang lebih cepat.\n\nTeknologi yang digunakan:\n- JavaScript Fetch API\n- JSON untuk pertukaran data\n- Modal untuk form input\n- Real-time table update\n- File upload dengan preview', NULL, NOW(), NOW()),
(5, 'Keamanan Aplikasi Web', 'Charlie Wilson', 'Keamanan adalah aspek penting dalam pengembangan aplikasi web. Beberapa praktik terbaik:\n\n1. Input Validation - Validasi semua input dari user\n2. Password Hashing - Gunakan bcrypt atau Argon2\n3. SQL Injection Prevention - Gunakan prepared statements\n4. XSS Protection - Escape output HTML\n5. CSRF Token - Lindungi form dari serangan CSRF\n6. HTTPS - Enkripsi komunikasi client-server\n7. Authentication & Authorization - Kontrol akses user', NULL, NOW(), NOW());

-- --------------------------------------------------------
-- Indexes dan AUTO_INCREMENT
-- --------------------------------------------------------
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

COMMIT;
