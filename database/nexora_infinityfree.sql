-- NEXORA TOP UP: schema lengkap untuk hosting
-- Buat database kosong di InfinityFree, pilih database tersebut di phpMyAdmin,
-- lalu import file ini. Jangan jalankan USE/database create karena nama DB hosting berawalan akun.
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  game_name VARCHAR(100) NOT NULL,
  player_id VARCHAR(60) NOT NULL,
  server_id VARCHAR(40) DEFAULT NULL,
  package_name VARCHAR(120) NOT NULL,
  price INT NOT NULL,
  payment_method VARCHAR(60) NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Menunggu pembayaran',
  admin_note VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_orders_user_id (user_id),
  INDEX idx_orders_status (status),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
