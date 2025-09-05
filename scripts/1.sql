-- Удаление таблиц для чистой установки (опционально, если нужно сбрасывать)
-- SET FOREIGN_KEY_CHECKS = 0;
-- DROP TABLE IF EXISTS ...;
-- SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'buyer',
  created_at DATETIME NOT NULL,
  language VARCHAR(10) DEFAULT 'ru'
);

CREATE TABLE IF NOT EXISTS wallets (
  user_id INT PRIMARY KEY,
  balance_available DOUBLE NOT NULL DEFAULT 0,
  balance_escrow DOUBLE NOT NULL DEFAULT 0,
  currency VARCHAR(10) NOT NULL DEFAULT 'USD',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS listings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  seller_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  price DOUBLE NOT NULL,
  currency VARCHAR(10) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL,
  FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  buyer_id INT,
  seller_id INT,
  listing_id INT,
  amount DOUBLE,
  currency VARCHAR(10),
  status VARCHAR(50),
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type VARCHAR(50) NOT NULL,
  amount DOUBLE NOT NULL,
  order_id INT,
  status VARCHAR(50) NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS disputes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  opened_by INT,
  reason TEXT,
  status VARCHAR(50) DEFAULT 'open',
  admin_notes TEXT,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  user_id INT,
  text TEXT,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS ratings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  from_user INT,
  to_user INT,
  order_id INT,
  rating INT,
  review TEXT,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS kyc (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  document_data TEXT,
  status VARCHAR(50) DEFAULT 'pending',
  uploaded_at DATETIME,
  reviewed_at DATETIME
);

CREATE TABLE IF NOT EXISTS currency_rates (
  code VARCHAR(10) PRIMARY KEY,
  rate_to_usd DOUBLE NOT NULL
);

CREATE TABLE IF NOT EXISTS tariffs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  commission_percent DOUBLE NOT NULL DEFAULT 5,
  listing_limit INT NOT NULL DEFAULT 100,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS user_tariffs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  tariff_id INT NOT NULL,
  subscribed_at DATETIME
);

CREATE TABLE IF NOT EXISTS payment_providers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  driver VARCHAR(100) NOT NULL,
  config_json TEXT,
  enabled TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS payout_info (
  user_id INT PRIMARY KEY,
  provider VARCHAR(100) NOT NULL,
  details TEXT NOT NULL,
  updated_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Добавляем админа
INSERT IGNORE INTO users (id, email, password_hash, name, role, created_at)
VALUES (1, 'admin@example.com', '', 'Administrator', 'admin', NOW());

-- Курсы валют
INSERT IGNORE INTO currency_rates (code, rate_to_usd)
VALUES 
  ('USD', 1.0),
  ('EUR', 0.92),
  ('UAH', 36.8);

-- Тарифы
INSERT IGNORE INTO tariffs (id, name, commission_percent, listing_limit, created_at)
VALUES 
  (1, 'Free', 5, 10, NOW()),
  (2, 'Pro', 3, 100, NOW());
