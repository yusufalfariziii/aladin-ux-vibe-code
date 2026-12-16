CREATE DATABASE IF NOT EXISTS aladin_ux_demo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE aladin_ux_demo;

CREATE TABLE IF NOT EXISTS payment_methods (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(255) NOT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  display_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_scenarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  title VARCHAR(120) NOT NULL,
  status_label VARCHAR(80) NOT NULL,
  message VARCHAR(500) NOT NULL,
  sample_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  is_simulation TINYINT(1) NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO payment_methods (code, name, description, is_available, is_active, display_order)
VALUES
  ('virtual_account', 'Virtual Account', 'Metode pembayaran VA untuk skenario prototype.', 1, 1, 1),
  ('qris', 'QRIS', 'Pilihan QRIS sebagai alternatif konseptual.', 1, 1, 2),
  ('bank_transfer', 'Transfer Bank', 'Pilihan transfer bank sebagai alternatif konseptual.', 1, 1, 3),
  ('e_wallet', 'E-Wallet', 'Pilihan dompet digital sebagai alternatif konseptual.', 1, 1, 4)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  description = VALUES(description),
  is_available = VALUES(is_available),
  is_active = VALUES(is_active),
  display_order = VALUES(display_order);

INSERT INTO payment_scenarios (code, title, status_label, message, sample_amount, is_simulation, is_active)
VALUES
  ('va_available', 'Belanja Online', 'Virtual Account tersedia', 'VA tersedia pada skenario simulasi. Nomor dan nominal hanya data contoh.', 249000.00, 1, 1),
  ('va_unavailable', 'Belanja Online', 'Virtual Account tidak tersedia', 'VA tidak tersedia pada skenario simulasi. Pengguna dapat melihat metode alternatif.', 150000.00, 1, 1)
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  status_label = VALUES(status_label),
  message = VALUES(message),
  sample_amount = VALUES(sample_amount),
  is_simulation = VALUES(is_simulation),
  is_active = VALUES(is_active);
