PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  name TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'buyer',
  created_at TEXT NOT NULL,
  language TEXT DEFAULT 'ru'
);

CREATE TABLE IF NOT EXISTS wallets (
  user_id INTEGER PRIMARY KEY,
  balance_available REAL NOT NULL DEFAULT 0,
  balance_escrow REAL NOT NULL DEFAULT 0,
  currency TEXT NOT NULL DEFAULT 'USD',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS listings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  seller_id INTEGER NOT NULL,
  title TEXT NOT NULL,
  description TEXT,
  price REAL NOT NULL,
  currency TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'active',
  created_at TEXT NOT NULL,
  FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  buyer_id INTEGER,
  seller_id INTEGER,
  listing_id INTEGER,
  amount REAL,
  currency TEXT,
  status TEXT,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  type TEXT NOT NULL,
  amount REAL NOT NULL,
  order_id INTEGER,
  status TEXT NOT NULL,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS disputes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER,
  opened_by INTEGER,
  reason TEXT,
  status TEXT DEFAULT 'open',
  admin_notes TEXT,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER,
  user_id INTEGER,
  text TEXT,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS ratings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  from_user INTEGER,
  to_user INTEGER,
  order_id INTEGER,
  rating INTEGER,
  review TEXT,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS kyc (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  document_data TEXT,
  status TEXT DEFAULT 'pending',
  uploaded_at TEXT,
  reviewed_at TEXT
);

CREATE TABLE IF NOT EXISTS currency_rates (
  code TEXT PRIMARY KEY,
  rate_to_usd REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS tariffs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  commission_percent REAL NOT NULL DEFAULT 5,
  listing_limit INTEGER NOT NULL DEFAULT 100,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS user_tariffs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  tariff_id INTEGER NOT NULL,
  subscribed_at TEXT
);

CREATE TABLE IF NOT EXISTS payment_providers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  driver TEXT NOT NULL,
  config_json TEXT,
  enabled INTEGER NOT NULL DEFAULT 0,
  created_at TEXT
);

CREATE TABLE IF NOT EXISTS payout_info (
  user_id INTEGER PRIMARY KEY,
  provider TEXT NOT NULL,
  details TEXT NOT NULL,
  updated_at TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- seed admin
INSERT OR IGNORE INTO users (id,email,password_hash,name,role,created_at) VALUES (1,'admin@example.com','', 'Administrator','admin', datetime('now'));
INSERT OR IGNORE INTO currency_rates (code, rate_to_usd) VALUES ('USD',1.0),('EUR',0.92),('UAH',36.8);
INSERT OR IGNORE INTO tariffs (id,name,commission_percent,listing_limit,created_at) VALUES (1,'Free',5,10,datetime('now')), (2,'Pro',3,100,datetime('now'));
