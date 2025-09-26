
-- Tabel users untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY, -- PK
  username VARCHAR(50) UNIQUE NOT NULL, -- Username unik
  password_hash VARCHAR(255) NOT NULL, -- Hash password
  role ENUM('admin','user') DEFAULT 'user' -- Peran pengguna
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; -- Engine/charset
