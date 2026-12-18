-- Jalankan SATU KALI pada database nexora_topup.
USE nexora_topup;
ALTER TABLE orders
  ADD COLUMN admin_note VARCHAR(500) NULL AFTER status,
  ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;
