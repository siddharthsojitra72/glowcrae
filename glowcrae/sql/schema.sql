-- Schema for glowcrae SQLite database
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  is_admin INTEGER DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  slug TEXT NOT NULL UNIQUE,
  description TEXT,
  image_url TEXT,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  description TEXT,
  short_description TEXT,
  price DECIMAL(10,2) NOT NULL,
  compare_price DECIMAL(10,2),
  sku TEXT UNIQUE,
  stock_quantity INTEGER DEFAULT 0,
  category_id INTEGER,
  image_url TEXT,
  gallery_images TEXT, -- JSON array of image URLs
  is_featured INTEGER DEFAULT 0,
  is_active INTEGER DEFAULT 1,
  meta_title TEXT,
  meta_description TEXT,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS cart_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  session_id TEXT NOT NULL,
  user_id INTEGER,
  product_id INTEGER NOT NULL,
  quantity INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  order_number TEXT NOT NULL UNIQUE,
  status TEXT NOT NULL DEFAULT 'pending',
  total_amount DECIMAL(10,2) NOT NULL,
  shipping_amount DECIMAL(10,2) DEFAULT 0,
  tax_amount DECIMAL(10,2) DEFAULT 0,
  customer_name TEXT NOT NULL,
  customer_email TEXT NOT NULL,
  shipping_address TEXT NOT NULL,
  billing_address TEXT,
  payment_method TEXT,
  payment_status TEXT DEFAULT 'pending',
  notes TEXT,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL,
  product_id INTEGER NOT NULL,
  quantity INTEGER NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS reviews (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  product_id INTEGER NOT NULL,
  user_id INTEGER,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
  title TEXT,
  comment TEXT,
  is_approved INTEGER DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Password reset tokens
CREATE TABLE IF NOT EXISTS password_resets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  token TEXT NOT NULL UNIQUE,
  expires_at TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert sample categories
INSERT OR IGNORE INTO categories (name, slug, description) VALUES 
('Face Care', 'face-care', 'Premium face care products for all skin types'),
('Eye Care', 'eye-care', 'Specialized eye care treatments and creams'),
('Moisturizers', 'moisturizers', 'Hydrating moisturizers for healthy skin'),
('Serums', 'serums', 'Concentrated serums for targeted skin concerns'),
('Masks', 'masks', 'Nourishing face masks for deep skin treatment');

-- Insert sample products
INSERT OR IGNORE INTO products (name, slug, description, short_description, price, compare_price, sku, stock_quantity, category_id, image_url, is_featured) VALUES 
('24K Gold Face Mask', '24k-gold-face-mask', 'Our premium 24K Gold Face Mask hydrates, brightens, and revitalizes your skin with a luxurious spa-like experience. Infused with real gold particles and natural botanicals.', 'Premium 24K Gold Face Mask for hydration and brightening', 49.99, 59.99, 'GOLD-MASK-001', 50, 5, 'assets/24K-Gold-Face-Mask.webp', 1),
('Botanical Radiance Cream', 'botanical-radiance-cream', 'Discover the nourishing power of our Botanical Radiance Cream. This luxurious moisturizer combines natural botanicals with advanced skincare technology.', 'Nourishing botanical cream for radiant skin', 34.99, 44.99, 'BOT-CREAM-001', 75, 3, 'assets/hero-product-img.jpg', 1),
('HydraBoost Gel', 'hydraboost-gel', 'Our HydraBoost Gel locks in moisture all day long with lightweight, non-greasy formula perfect for all skin types.', 'Lightweight hydrating gel for all-day moisture', 29.99, NULL, 'HYDRA-GEL-001', 100, 3, 'assets/hero-product-img1.jpg', 1),
('Bright Eye Cream', 'bright-eye-cream', 'Specialized eye cream that targets dark circles, puffiness, and fine lines around the delicate eye area.', 'Anti-aging eye cream for brighter eyes', 39.99, 49.99, 'EYE-CREAM-001', 60, 2, 'assets/Bright-Eye-Cream.webp', 1),
('Glowic Glow Serum', 'glowic-glow-serum', 'Our signature glow serum with vitamin C and hyaluronic acid for radiant, youthful-looking skin.', 'Vitamin C serum for radiant glow', 54.99, 64.99, 'GLOW-SERUM-001', 40, 4, 'assets/hero-product-img2.jpg', 1),
('Premium Skincare Set', 'premium-skincare-set', 'Complete skincare routine with our best-selling products including cleanser, toner, serum, and moisturizer.', 'Complete 4-step skincare routine', 129.99, 159.99, 'PREMIUM-SET-001', 25, 1, 'assets/hero-product-img2.jpg', 1);
