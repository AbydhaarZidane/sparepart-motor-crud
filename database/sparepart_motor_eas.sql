CREATE DATABASE IF NOT EXISTS sparepart_motor_eas
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE sparepart_motor_eas;

DROP TABLE IF EXISTS spareparts;

CREATE TABLE spareparts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jumlah INT UNSIGNED NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    gambar VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO spareparts (nama, jumlah, harga, gambar) VALUES
('Oli Mesin 10W-40', 35, 65000, NULL),
('Busi Iridium', 18, 85000, NULL),
('Kampas Rem Depan', 24, 45000, NULL),
('Kampas Rem Belakang', 20, 42000, NULL),
('Rantai Motor 428H', 12, 135000, NULL),
('Gear Set 14-35T', 10, 210000, NULL),
('Filter Udara', 30, 38000, NULL),
('Aki Kering 12V', 8, 285000, NULL),
('Lampu LED H6', 16, 75000, NULL),
('Ban Tubeless 80/90', 14, 235000, NULL),
('Seal Shock Depan', 22, 32000, NULL),
('Kabel Gas', 19, 28000, NULL),
('Kabel Rem Belakang', 17, 26000, NULL),
('Spion Motor Universal', 25, 55000, NULL),
('Bearing Roda Depan', 21, 36000, NULL),
('Bearing Roda Belakang', 21, 39000, NULL),
('CVT Roller 12 Gram', 15, 58000, NULL),
('V-Belt Matic', 13, 125000, NULL),
('Handle Rem Kanan', 20, 47000, NULL),
('Filter Oli', 26, 30000, NULL);