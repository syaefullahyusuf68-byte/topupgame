CREATE DATABASE IF NOT EXISTS nexora_topup
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE nexora_topup;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_name VARCHAR(100) NOT NULL,
    player_id VARCHAR(60) NOT NULL,
    server_id VARCHAR(40) DEFAULT NULL,
    package_name VARCHAR(120) NOT NULL,
    price INT NOT NULL,
    payment_method VARCHAR(40) NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Menunggu pembayaran',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;