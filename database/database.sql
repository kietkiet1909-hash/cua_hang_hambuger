```sql
CREATE DATABASE IF NOT EXISTS bun_beyond
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bun_beyond;

-- ==========================================
-- 1. USERS
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    language CHAR(2) NOT NULL DEFAULT 'vi',
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_active (role, active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 2. PRODUCTS
-- ==========================================

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(12,2) UNSIGNED NOT NULL,
    category ENUM('burgers','sides','drinks') NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT 'assets/images/burger.svg',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    KEY idx_products_active_category (active, category),
    KEY idx_products_featured (featured, active),

    CONSTRAINT chk_product_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 3. PRODUCT TRANSLATIONS
-- ==========================================

CREATE TABLE IF NOT EXISTS product_translations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    language CHAR(2) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_product_language (product_id, language),

    CONSTRAINT fk_translations_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 4. ORDERS
-- ==========================================

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    note VARCHAR(500) NOT NULL DEFAULT '',
    total DECIMAL(12,2) UNSIGNED NOT NULL,
    status ENUM(
        'pending',
        'confirmed',
        'preparing',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    language CHAR(2) NOT NULL DEFAULT 'vi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    KEY idx_orders_status_created (status, created_at),
    KEY idx_orders_user_created (user_id, created_at),

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT chk_order_total CHECK (total >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 5. ORDER ITEMS
-- ==========================================

CREATE TABLE IF NOT EXISTS order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) UNSIGNED NOT NULL,
    line_total DECIMAL(12,2) UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    KEY idx_order_items_order (order_id),

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE SET NULL,

    CONSTRAINT chk_item_quantity CHECK (quantity > 0),
    CONSTRAINT chk_item_price CHECK (unit_price >= 0),
    CONSTRAINT chk_item_total CHECK (line_total >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 6. PASSWORD RESETS
-- ==========================================

CREATE TABLE IF NOT EXISTS password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_password_reset_user (user_id),
    UNIQUE KEY uq_password_reset_token (token_hash),
    KEY idx_password_reset_expiry (expires_at, used_at),

    CONSTRAINT fk_password_reset_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 7. LOGIN ATTEMPTS
-- ==========================================

CREATE TABLE IF NOT EXISTS login_attempts (
    attempt_key CHAR(64) PRIMARY KEY,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    last_attempt DATETIME NOT NULL,

    KEY idx_login_attempt_time (last_attempt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- 8. SAMPLE PRODUCTS
-- ==========================================

INSERT INTO products
(id, name, description, price, category, image, featured, active)
VALUES
(1, 'The Classic',
 'Juicy grilled beef, cheddar, crisp lettuce, tomato and our house sauce.',
 89000, 'burgers', 'assets/images/burger.svg', 1, 1),

(2, 'Smoky BBQ',
 'Flame-grilled beef, smoked cheese, caramelized onion and BBQ sauce.',
 109000, 'burgers', 'assets/images/burger.svg', 1, 1),

(3, 'Crispy Chicken',
 'Golden crispy chicken, fresh slaw and creamy herb mayo.',
 95000, 'burgers', 'assets/images/burger.svg', 1, 1),

(4, 'Golden Fries',
 'Crispy, fluffy fries with a pinch of sea salt.',
 39000, 'sides', 'assets/images/fries.svg', 0, 1),

(5, 'Garden Salad',
 'Seasonal greens, cherry tomatoes and a bright citrus dressing.',
 49000, 'sides', 'assets/images/salad.svg', 0, 1),

(6, 'House Lemonade',
 'Freshly squeezed lemons, a little sweetness and lots of ice.',
 35000, 'drinks', 'assets/images/drink.svg', 0, 1)

AS new
ON DUPLICATE KEY UPDATE
name = new.name,
description = new.description,
price = new.price,
category = new.category,
image = new.image,
featured = new.featured,
active = new.active;


-- ==========================================
-- 9. PRODUCT TRANSLATIONS
-- ==========================================

INSERT INTO product_translations
(product_id, language, name, description)
VALUES

(1, 'vi', 'Burger Cổ Điển',
 'Bò nướng mọng nước, phô mai cheddar, xà lách, cà chua và sốt nhà làm.'),

(1, 'ja', 'クラシックバーガー',
 'ジューシーなビーフ、チェダー、レタス、トマト、自家製ソース。'),

(2, 'vi', 'Burger BBQ Khói',
 'Bò nướng lửa, phô mai hun khói, hành tây caramel và sốt BBQ.'),

(2, 'ja', 'スモーキーBBQ',
 '直火焼きビーフ、スモークチーズ、キャラメリゼオニオン、BBQソース。'),

(3, 'vi', 'Burger Gà Giòn',
 'Gà chiên giòn vàng, xà lách trộn tươi và sốt mayo thảo mộc.'),

(3, 'ja', 'クリスピーチキン',
 'サクサクのチキン、新鮮なコールスロー、ハーブマヨ。'),

(4, 'vi', 'Khoai Tây Chiên',
 'Khoai tây vàng giòn bên ngoài, mềm bên trong, thêm chút muối biển.'),

(4, 'ja', 'ゴールデンフライ',
 '外はカリッと中はホクホク、海塩をひとつまみ。'),

(5, 'vi', 'Salad Vườn Nhà',
 'Rau xanh theo mùa, cà chua bi và sốt cam chanh tươi mát.'),

(5, 'ja', 'ガーデンサラダ',
 '旬の野菜、チェリートマト、爽やかな柑橘ドレッシング。'),

(6, 'vi', 'Lemonade Nhà Làm',
 'Chanh tươi vắt tại qu