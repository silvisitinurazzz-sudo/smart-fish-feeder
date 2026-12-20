CREATE DATABASE IF NOT EXISTS smart_fish_feeder
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_fish_feeder;

CREATE TABLE IF NOT EXISTS feed_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  feed_name VARCHAR(100) NOT NULL,
  quantity_kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  minimum_kg DECIMAL(10,2) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feeding_schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(100) NOT NULL,
  feeding_time TIME NOT NULL,
  amount_gram INT NOT NULL DEFAULT 10,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feeding_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  amount_gram INT NOT NULL DEFAULT 0,
  source VARCHAR(30) NOT NULL DEFAULT 'Manual',
  status VARCHAR(30) NOT NULL DEFAULT 'Berhasil'
);

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  type VARCHAR(30) NOT NULL DEFAULT 'info',
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS app_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NOT NULL
);

INSERT INTO feed_stock (feed_name, quantity_kg, minimum_kg)
SELECT 'Pelet ikan', 7.50, 1.00
WHERE NOT EXISTS (SELECT 1 FROM feed_stock);

INSERT INTO feeding_schedules (label, feeding_time, amount_gram, is_active)
SELECT 'Pakan pagi', '08:00:00', 10, 1
WHERE NOT EXISTS (SELECT 1 FROM feeding_schedules);

INSERT INTO feeding_schedules (label, feeding_time, amount_gram, is_active)
SELECT 'Pakan sore', '16:00:00', 10, 1
WHERE NOT EXISTS (SELECT 1 FROM feeding_schedules);

INSERT INTO app_settings (setting_key, setting_value)
VALUES ('pond_name','Kolam Ikan'), ('device_name','Smart Fish Feeder'), ('low_stock_threshold','1')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
