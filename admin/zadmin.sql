CREATE TABLE admin_settings (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    setting_key         VARCHAR(100) NOT NULL UNIQUE,
    setting_value       TEXT NULL,
    setting_type        ENUM('string', 'number', 'boolean', 'json', 'textarea') DEFAULT 'string',
    description         VARCHAR(255) NULL,
    is_encrypted        TINYINT(1) DEFAULT 0, -- useful for keys
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- Insert all necessary settings (with examples)
-- ========================================

INSERT INTO admin_settings (setting_key, setting_value, setting_type, description, is_encrypted) VALUES

-- Paystack Payment Gateway
('paystack_public_key',        'pk_live_yourpublickeyhere',        'string',   'Paystack Live Public Key', 0),
('paystack_secret_key',        'sk_live_yoursecretkeyhere',        'string',   'Paystack Live Secret Key', 1),
('paystack_test_public_key',   'pk_test_xxxxxxxxxxxxxxxx',         'string',   'Paystack Test Public Key', 0),
('paystack_test_secret_key',   'sk_test_xxxxxxxxxxxxxxxx',         'string',   'Paystack Test Secret Key', 1),
('paystack_mode',              'live',                             'string',   'live or test', 0),

-- Commission & Fees
('restaurant_commission_rate', '15',                               'number',   'Restaurant commission percentage (%) taken by platform', 0),
('delivery_fee_fixed',         '500',                              'number',   'Fixed delivery fee (in kobo if NGN)', 0),
('delivery_fee_per_km',        '100',                              'number',   'Delivery fee per kilometer (in kobo)', 0),
('minimum_order_amount',       '2000',                             'number',   'Minimum order amount before checkout allowed', 0),

-- Tax & VAT
('vat_percentage',             '7.5',                              'number',   'VAT/Tax percentage applied on orders', 0),
('service_charge_percentage',  '5',                                'number',   'Optional platform service charge %', 0),

-- Restaurant Payout Settings
('payout_cycle_days',          '7',                                'number',   'How often payouts are processed (weekly = 7)', 0),
('minimum_payout_amount',      '10000',                            'number',   'Minimum amount before auto-payout', 0),

-- General Restaurant Settings
('restaurant_name',            'Delicious Bites Restaurant',       'string',   'Restaurant / Platform name', 0),
('currency_code',              'NGN',                              'string',   'Currency code (NGN, USD, GBP etc.)', 0),
('currency_symbol',            '₦',                                'string',   'Currency symbol', 0),
('site_logo',                  '/uploads/logo.png',                'string',   'Path to logo', 0),
('site_favicon',               '/uploads/favicon.ico',             'string',   'Favicon path', 0),

-- Contact & Support
('support_email',              'support@yourrestaurant.com',       'string',   'Customer support email', 0),
('support_phone',              '+2348000000000',                   'string',   'Support phone number', 0),
('address',                    '123 Lagos Street, Ikeja',          'textarea', 'Physical address', 0),

-- Operational Hours (stored as JSON for flexibility)
('operating_hours',            '{\"monday\":{\"open\":\"08:00\",\"close\":\"22:00\",\"closed\":false},\"tuesday\":{\"open\":\"08:00\",\"close\":\"22:00\",\"closed\":false},\"wednesday\":{\"open\":\"08:00\",\"close\":\"22:00\",\"closed\":false},\"thursday\":{\"open\":\"08:00\",\"close\":\"22:00\",\"closed\":false},\"friday\":{\"open\":\"08:00\",\"close\":\"23:00\",\"closed\":false},\"saturday\":{\"open\":\"09:00\",\"close\":\"23:00\",\"closed\":false},\"sunday\":{\"open\":\"10:00\",\"close\":\"21:00\",\"closed\":false}}', 'json', 'Weekly opening hours', 0),

-- Features Toggle
('enable_delivery',            '1',                                'boolean',  'Enable delivery option', 0),
('enable_pickup',              '1',                                'boolean',  'Enable pickup option', 0),
('enable_table_booking',       '0',                                'boolean',  'Enable table reservation', 0),
('enable_wallet',              '1',                                'boolean',  'Enable customer wallet system', 0),

-- Notification Settings
('order_email_notification',   '1',                                'boolean',  'Send email on new order', 0),
('order_sms_notification',     '1',                                'boolean',  'Send SMS on new order', 0),
('admin_new_order_email',      'admin@yourrestaurant.com',         'string',   'Admin email for new order alerts', 0),

-- SEO & Meta
('meta_title',                 'Delicious Bites - Best Food in Town', 'string', 'Default meta title', 0),
('meta_description',           'Order delicious meals online...',   'textarea', 'Default meta description', 0),

-- Maintenance Mode
('maintenance_mode',           '0',                                'boolean',  'Turn on/off maintenance mode', 0),
('maintenance_message',        'We are currently under maintenance. Be back soon!', 'textarea', 'Message shown during maintenance', 0);




-- ========================================
-- 1. Admin Settings (you already have this)
-- ========================================
CREATE TABLE admin_settings (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    setting_key     VARCHAR(100) NOT NULL UNIQUE,
    setting_value   TEXT NULL,
    setting_type    ENUM('string','number','boolean','json','textarea') DEFAULT 'string',
    description     VARCHAR(255) NULL,
    is_encrypted    TINYINT(1) DEFAULT 0,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- 2. Users (Customers, Admin, Staff, Delivery Riders)
-- ========================================
CREATE TABLE users (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(191) NOT NULL,
    email           VARCHAR(191) UNIQUE NOT NULL,
    phone           VARCHAR(20) UNIQUE NULL,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('customer','admin','staff','rider') DEFAULT 'customer',
    email_verified_at TIMESTAMP NULL,
    phone_verified_at TIMESTAMP NULL,
    remember_token  VARCHAR(100) NULL,
    status          ENUM('active','inactive','banned') DEFAULT 'active',
    avatar          VARCHAR(255) NULL,
    deleted_at      TIMESTAMP NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ========================================
-- 3. Categories
-- ========================================
CREATE TABLE categories (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    slug            VARCHAR(120) UNIQUE NOT NULL,
    image           VARCHAR(255) NULL,
    icon            VARCHAR(100) NULL,
    is_active       TINYINT(1) DEFAULT 1,
    sort_order      INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ========================================
-- 4. Menu Items (Foods)
-- ========================================
CREATE TABLE menu_items (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    category_id         INT NOT NULL,
    name                VARCHAR(150) NOT NULL,
    slug                VARCHAR(170) UNIQUE NOT NULL,
    description         TEXT NULL,
    image               VARCHAR(255) NULL,
    price               DECIMAL(10,2) NOT NULL, -- in base currency (e.g., NGN)
    discount_price      DECIMAL(10,2) NULL,
    is_veg              TINYINT(1) DEFAULT 0,
    is_available        TINYINT(1) DEFAULT 1,
    calories            INT NULL,
    preparation_time    INT NULL COMMENT 'in minutes',
    rating              DECIMAL(3,2) DEFAULT 0,
    total_reviews       INT DEFAULT 0,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ========================================
-- 5. Extra Addons (e.g., Extra Cheese, Spicy)
-- ========================================
CREATE TABLE addons (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    price       DECIMAL(8,2) NOT NULL,
    is_active   TINYINT(1) DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE menu_item_addons (
    menu_item_id    BIGINT NOT NULL,
    addon_id        INT NOT NULL,
    PRIMARY KEY (menu_item_id, addon_id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE,
    FOREIGN KEY (addon_id) REFERENCES addons(id) ON DELETE CASCADE
);

-- ========================================
-- 6. Cart
-- ========================================
CREATE TABLE carts (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT NULL, -- guest = NULL
    session_id      VARCHAR(100) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_session (user_id, session_id)
);

CREATE TABLE cart_items (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    cart_id         BIGINT NOT NULL,
    menu_item_id    BIGINT NOT NULL,
    quantity        INT NOT NULL DEFAULT 1,
    price           DECIMAL(10,2) NOT NULL,
    notes           VARCHAR(255) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

CREATE TABLE cart_item_addons (
    cart_item_id    BIGINT NOT NULL,
    addon_id        INT NOT NULL,
    price           DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (cart_item_id, addon_id),
    FOREIGN KEY (cart_item_id) REFERENCES cart_items(id) ON DELETE CASCADE,
    FOREIGN KEY (addon_id) REFERENCES addons(id) ON DELETE CASCADE
);

-- ========================================
-- 7. Addresses (Customer Delivery Addresses)
-- ========================================
CREATE TABLE addresses (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT NOT NULL,
    title           VARCHAR(50) NULL COMMENT 'Home, Work, etc.',
    address         VARCHAR(255) NOT NULL,
    latitude        DECIMAL(10,8) NULL,
    longitude       DECIMAL(11,8) NULL,
    is_default      TINYINT(1) DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ========================================
-- 8. Orders
-- ========================================
CREATE TABLE orders (
    id                      BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_number            VARCHAR(30) UNIQUE NOT NULL,
    user_id                 BIGINT NOT NULL,
    address_id              BIGINT NULL,
    subtotal                DECIMAL(12,2) NOT NULL,
    delivery_fee            DECIMAL(10,2) DEFAULT 0,
    service_charge          DECIMAL(10,2) DEFAULT 0,
    vat_amount              DECIMAL(10,2) DEFAULT 0,
    discount_amount         DECIMAL(10,2) DEFAULT 0,
    total                   DECIMAL(12,2) NOT NULL,
    payment_method          ENUM('cash','card','wallet') DEFAULT 'cash',
    payment_status          ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    order_status            ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    rider_id                BIGINT NULL,
    notes                   TEXT NULL,
    placed_at               TIMESTAMP NULL,
    accepted_at             TIMESTAMP NULL,
    prepared_at             TIMESTAMP NULL,
    out_for_delivery_at     TIMESTAMP NULL,
    delivered_at            TIMESTAMP NULL,
    cancelled_at            TIMESTAMP NULL,
    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL,
    FOREIGN KEY (rider_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ========================================
-- 9. Order Items
-- ========================================
CREATE TABLE order_items (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT NOT NULL,
    menu_item_id    BIGINT NOT NULL,
    name            VARCHAR(150) NOT NULL, -- snapshot
    price           DECIMAL(10,2) NOT NULL,
    quantity        INT NOT NULL,
    notes           VARCHAR(255) NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);

CREATE TABLE order_item_addons (
    order_item_id   BIGINT NOT NULL,
    addon_name      VARCHAR(100) NOT NULL,
    addon_price     DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (order_item_id, addon_name),
    FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE CASCADE
);

-- ========================================
-- 10. Transactions (Paystack webhook logs & payments)
-- ========================================
CREATE TABLE payment_transactions (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id            BIGINT NULL,
    user_id             BIGINT NOT NULL,
    reference           VARCHAR(100) UNIQUE NOT NULL,
    gateway             VARCHAR(50) DEFAULT 'paystack',
    amount              DECIMAL(12,2) NOT NULL,
    status              ENUM('pending','success','failed') DEFAULT 'pending',
    payload             JSON NULL,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE payment_transactions (
    id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT NULL,
    user_id BIGINT NOT NULL,
    reference VARCHAR(100) NOT NULL,
    gateway VARCHAR(50) DEFAULT 'paystack',
    amount DECIMAL(12,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    payload TEXT NULL,                          -- replaced JSON with TEXT
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY uniq_reference (reference),
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) 

-- ========================================
-- 11. Wallet System (Optional)
-- ========================================
CREATE TABLE wallets (
    user_id         BIGINT PRIMARY KEY,
    balance         DECIMAL(12,2) DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE wallet_transactions (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    type            ENUM('credit','debit') NOT NULL,
    description     VARCHAR(255) NULL,
    reference       VARCHAR(100) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ========================================
-- 12. Reviews & Ratings
-- ========================================
CREATE TABLE reviews (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT NOT NULL,
    user_id         BIGINT NOT NULL,
    menu_item_id    BIGINT NULL,
    rating          TINYINT CHECK (rating >= 1 AND rating <= 5),
    comment         TEXT NULL,
    is_approved     TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL,
    UNIQUE KEY unique_order_review (order_id)
);

-- ========================================
-- 13. Banners / Sliders
-- ========================================
CREATE TABLE banners (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(150) NOT NULL,
    image           VARCHAR(255) NOT NULL,
    link            VARCHAR(255) NULL,
    is_active       TINYINT(1) DEFAULT 1,
    sort_order      INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);