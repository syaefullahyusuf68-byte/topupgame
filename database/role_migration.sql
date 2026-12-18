-- Jalankan SATU KALI pada database nexora_topup yang sudah ada.
USE nexora_topup;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jalankan baris ALTER ini hanya jika kolom user_id belum ada di tabel orders.
ALTER TABLE orders ADD COLUMN user_id INT NULL AFTER id;
CREATE INDEX idx_orders_user_id ON orders(user_id);

-- Setelah akun admin didaftarkan dari halaman Register, ubah role-nya melalui SQL:
-- UPDATE users SET role='admin' WHERE email='email-admin@contoh.com';
