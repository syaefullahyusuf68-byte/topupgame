-- Jalankan file ini satu kali jika database nexora_topup lama sudah dibuat.
USE nexora_topup;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Setelah membuat akun melalui halaman Register, jadikan akun tersebut admin
-- dengan mengganti email di bawah sesuai email akun milikmu:
-- UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
