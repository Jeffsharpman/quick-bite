CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(50),
    role ENUM('customer', 'restaurant_owner', 'staff', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

ALTER TABLE users 
MODIFY COLUMN role 
ENUM('customer', 'restaurant_owner', 'branch_manager', 'staff', 'admin') DEFAULT 'customer';

ALTER TABLE users 
MODIFY COLUMN  
role ENUM('customer', 'restaurant_owner', 'branch_manager', 'staff', 'rider', 'admin') DEFAULT 'customer'

ALTER TABLE orders 
MODIFY COLUMN  
payment_method ENUM('card', 'bank_transfer', 'cash_on_delivery', 'online') NOT NULL,
    status ENUM('pending_payment', 'payment_completed', 'pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'failed') DEFAULT 'pending', 

CREATE INDEX idx_location ON branches(country, state, city, address_line1);
CREATE INDEX idx_default ON branches(is_active);



CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    address VARCHAR(255),
    phone_number VARCHAR(50),
    logo VARCHAR(255),
    delivery_fee DECIMAL(10, 2) DEFAULT 0.00,
    minimum_order DECIMAL(10, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ALTER TABLE reviews
-- ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 0 AFTER menu_id;
ALTER TABLE restaurants
    -- 1. Delete the old column
    DROP COLUMN business_hours, 
    
    -- 2. Add the new columns with their data types and position
    ADD COLUMN opening_hours TIME AFTER delivery_fee, 
    ADD COLUMN closing_hours TIME AFTER opening_hours;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bio VARCHAR(255),
    image_url VARCHAR(255),
    loyalty_points INT DEFAULT 0,
    preferred_branch_id INT DEFAULT NULL,
    preferred_payment_method ENUM('card', 'bank_transfer', 'online', 'cash_on_delivery') DEFAULT 'cash_on_delivery',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (preferred_branch_id) REFERENCES branches(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    ingredients TEXT,
    allergens TEXT,
    active BOOLEAN DEFAULT TRUE,
    delivery_time VARCHAR(20) DEFAULT '25-35 min',
    veg TINYINT(1) DEFAULT 1,
    trending TINYINT(1) DEFAULT 0,
    popular TINYINT(1) DEFAULT 0,
    favorite TINYINT(1) DEFAULT 0,
    COLUMN branch_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL
);


CREATE TABLE addons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    branch_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE menu_addons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    addon_id INT NOT NULL,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE,
    FOREIGN KEY (addon_id) REFERENCES addons(id) ON DELETE CASCADE
);

CREATE TABLE ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    unit VARCHAR(50),
    stock_level DECIMAL(10, 2) DEFAULT 0.00,
    low_threshold DECIMAL(10, 2) DEFAULT 0.00,
    supplier VARCHAR(255),
    branch_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE menu_ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE
);

CREATE TABLE addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    street VARCHAR(255) NOT NULL,
    city VARCHAR(255) NOT NULL,
    state VARCHAR(255),
    zip_code VARCHAR(50),
    country VARCHAR(255) DEFAULT 'Nigeria',
    is_default BOOLEAN DEFAULT FALSE,
    title VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10, 2) NOT NULL,
    min_order DECIMAL(10, 2) DEFAULT 0.00,
    max_discount DECIMAL(10, 2),
    usage_limit INT DEFAULT 1,
    used_count INT DEFAULT 0,
    expiry_date DATE,
    branch_id INT DEFAULT NULL,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    branch_id INT NOT NULL,    -- Moved up and fixed
    address_id INT,
    
    delivery_fee  DECIMAL(10,2) DEFAULT 49.00,  -- Single definition
    service_fee   DECIMAL(10,2) DEFAULT 15.00,
    tax           DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10, 2) DEFAULT 0.00,
    
    total_amount DECIMAL(10, 2) NOT NULL, -- Redundant, but kept for compatibility
    grand_total DECIMAL(10, 2) NOT NULL,
    
    paystack_ref VARCHAR(100) UNIQUE NULL, -- Increased size & made nullable (for COD orders)
    
    payment_method ENUM('card', 'bank_transfer', 'cash_on_delivery', 'online') NOT NULL, -- Added 'online'
    status ENUM('pending_payment', 'pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'failed') DEFAULT 'pending', -- Added 'pending_payment'
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL
);


CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    branch_id INT NOT NULL,
    address_id INT,
    
    delivery_fee  DECIMAL(10,2) DEFAULT 49.00,
    service_fee   DECIMAL(10,2) DEFAULT 15.00,
    tax           DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10, 2) DEFAULT 0.00,
    
    total_amount DECIMAL(10, 2) NOT NULL,
    grand_total DECIMAL(10, 2) NOT NULL,
    
    -- New/Modified Column
    amount_paid DECIMAL(10, 2) DEFAULT 0.00, -- <--- ADDED THIS COLUMN
    
    paystack_ref VARCHAR(100) UNIQUE NULL,
    
    payment_method ENUM('card', 'bank_transfer', 'cash_on_delivery', 'online') NOT NULL,
    status ENUM('pending_payment', 'pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'failed') DEFAULT 'pending_payment', -- Changed default to 'pending_payment' for online orders
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL
);


CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
);



ADD amount_paid DECIMAL(10, 2) DEFAULT 0.00,
ALTER TABLE orders 
MODIFY COLUMN status 
ENUM('pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'failed') 
NOT NULL DEFAULT 'pending';

ALTER TABLE users 
ADD COLUMN status 
status ENUM('active', 'banned') DEFAULT 'banned' AFTER role

ALTER TABLE orders MODIFY    status ENUM('pending_payment', 'payment_completed', 'pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled', 'failed') DEFAULT 'pending', 




CREATE TABLE order_item_addons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_item_id INT NOT NULL,
    addon_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE CASCADE,
    FOREIGN KEY (addon_id) REFERENCES addons(id) ON DELETE CASCADE
);

CREATE TABLE order_coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    coupon_id INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    method ENUM('card', 'bank_transfer', 'cash') NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    order_id INT,
    menu_id INT,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    status ENUM('pending', 'approved', 'declined') NOT NULL DEFAULT 'pending'    ADD COLUMN branch_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE SET NULL
);
ALTER TABLE reviews
ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 0 AFTER menu_id;
ALTER TABLE reviews
    -- 1. Delete the old column
    DROP COLUMN active,
    
    -- 2. Add the new status column
    ADD COLUMN status ENUM('pending', 'approved', 'declined') NOT NULL DEFAULT 'pending' 
    AFTER rating; -- Or wherever you want to place the column

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    user_id INT NOT NULL,
    role ENUM('manager', 'kitchen_staff', 'delivery_person') NOT NULL,
    branch_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE;\,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    setting_key VARCHAR(255) NOT NULL,
    value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    position ENUM('homepage', 'menu', 'order') DEFAULT 'homepage',
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(255) NOT NULL, 
    address VARCHAR(255) NOT NULL,
    phone_number VARCHAR(50),
    business_hours TEXT,  
    delivery_fee DECIMAL(10, 2) DEFAULT 0.00,
    minimum_order DECIMAL(10, 2) DEFAULT 0.00,
    latitude DECIMAL(10, 7),  
    longitude DECIMAL(10, 7),
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

ALTER TABLE users DROP COLUMN email;

CREATE TABLE payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('card', 'bank_transfer') NOT NULL,
    details JSON NOT NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


INSERT INTO users (name, email, password, phone_number, role) VALUES 
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08012345678', 'admin'),
('Owner', 'owner@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08023456789', 'restaurant_owner'),
('John Doe', 'manager@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08034567890', 'branch_manager'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08045678901', 'customer'),
('jeff josh', 'staff@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08056789012', 'staff');

UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

INSERT INTO restaurants (owner_id, name, description, address, phone_number, logo, business_hours, delivery_fee, minimum_order) VALUES 
(2, 'Mama\'s Kitchen', 'Authentic Nigerian cuisine', '123 Main St, Lagos', '08012345678', 'logo.png', 'Mon-Sun 9AM-10PM', 500.00, 2000.00);

INSERT INTO branches (restaurant_id, name, address, phone_number, business_hours, delivery_fee, minimum_order, latitude, longitude) VALUES 
(1, 'Lagos Branch', '123 Main St, Lagos', '08012345678', 'Mon-Sun 9AM-10PM', 500.00, 2000.00, 6.5244, 3.3792),
(1, 'Abuja Branch', '456 Central Ave, Abuja', '08098765432', 'Mon-Sun 10AM-11PM', 600.00, 2500.00, 9.0765, 7.3986);

INSERT INTO customers (user_id, address, bio, image_url, loyalty_points, preferred_branch_id, preferred_payment_method) VALUES 
(3, '789 User St, Lagos', 'Food lover', 'john.jpg', 100, 1, 'card'),
(4, '101 Customer Rd, Abuja', 'Regular customer', 'jane.jpg', 50, 2, 'cash_on_delivery');

INSERT INTO categories (restaurant_id, name, description, icon) VALUES 
(1, 'Pizza', 'Delicious pizzas', 'fa-pizza-slice'),
(1, 'Burgers', 'Juicy burgers', 'fa-hamburger'),
(1, 'Desserts', 'Sweet treats', 'fa-ice-cream');

INSERT INTO menu (restaurant_id, category_id, name, description, price, image, ingredients, allergens, active, delivery_time, veg, trending, popular, favorite, branch_id) VALUES 
(1, 1, 'Pepperoni Pizza', 'Classic pepperoni', 4800.00, 'pizza.jpg', 'Pepperoni, cheese', 'Dairy', TRUE, '30-40 min', 0, 1, 1, 0, 1),
(1, 1, 'Veggie Pizza', 'Vegetarian delight', 4200.00, 'veggie.jpg', 'Veggies, cheese', 'Dairy', TRUE, '25-35 min', 1, 0, 1, 0, 1),
(1, 2, 'Classic Burger', 'Beef burger', 3200.00, 'burger.jpg', 'Beef, lettuce', NULL, TRUE, '20-30 min', 0, 1, 0, 1, 2),
(1, 3, 'Chocolate Brownie', 'Fudgy brownie', 1800.00, 'brownie.jpg', 'Chocolate, nuts', 'Nuts', TRUE, '15-25 min', 1, 0, 1, 0, NULL),
(1, 2, 'Chicken Burger', 'Grilled chicken', 3500.00, 'chicken_burger.jpg', 'Chicken, sauce', NULL, TRUE, '25-35 min', 0, 1, 0, 0, 2);

INSERT INTO addons (restaurant_id, name, price, branch_id) VALUES 
(1, 'Extra Cheese', 500.00, 1),
(1, 'Extra Sauce', 300.00, 1),
(1, 'Plantain', 800.00, 2);

INSERT INTO menu_addons (menu_id, addon_id) VALUES 
(1, 1),
(1, 2),
(3, 3);

INSERT INTO ingredients (restaurant_id, name, unit, stock_level, low_threshold, supplier, branch_id) VALUES 
(1, 'Cheese', 'kg', 50.00, 10.00, 'Dairy Co.', 1),
(1, 'Beef', 'kg', 30.00, 5.00, 'Meat Suppliers', 1),
(1, 'Chocolate', 'kg', 20.00, 5.00, 'Sweet Suppliers', 2),
(1, 'Chicken', 'kg', 40.00, 10.00, 'Poultry Farm', 2);

INSERT INTO menu_ingredients (menu_id, ingredient_id, quantity) VALUES 
(1, 1, 0.5),
(3, 2, 0.2),
(4, 3, 0.3),
(5, 4, 0.25);

INSERT INTO addresses (user_id, street, city, state, zip_code, country, is_default, title) VALUES 
(3, '789 User St', 'Lagos', 'Lagos', '100001', 'Nigeria', TRUE, 'Home'),
(3, 'Office Addr', 'Lagos', 'Lagos', '100002', 'Nigeria', FALSE, 'Work'),
(4, '101 Customer Rd', 'Abuja', 'Abuja', '900001', 'Nigeria', TRUE, 'Home');

INSERT INTO coupons (restaurant_id, code, discount_type, discount_value, min_order, max_discount, usage_limit, used_count, expiry_date, branch_id, active) VALUES 
(1, 'WELCOME20', 'percentage', 20.00, 2000.00, 1000.00, 100, 0, '2025-12-31', 1, TRUE),
(1, 'FLAT500', 'fixed', 500.00, 3000.00, NULL, 50, 0, '2025-11-30', NULL, TRUE);

INSERT INTO orders (order_code, user_id, restaurant_id, address_id, delivery_fee, service_fee, tax, total_amount, discount_amount, grand_total, branch_id, payment_method, status, notes) VALUES 
('QB-0001', 3, 1, 1, 500.00, 15.00, 200.00, 4800.00, 0.00, 5515.00, 1, 'card', 'delivered', 'No onions'),
('QB-0002', 4, 1, 3, 600.00, 15.00, 150.00, 3500.00, 500.00, 3765.00, 2, 'cash_on_delivery', 'pending', NULL),
('QB-0003', 3, 1, 2, 500.00, 15.00, 100.00, 1800.00, 0.00, 2415.00, 1, 'bank_transfer', 'preparing', 'Extra sweet');

INSERT INTO order_items (order_id, menu_id, quantity, price, subtotal) VALUES 
(1, 1, 1, 4800.00, 4800.00),
(2, 5, 1, 3500.00, 3500.00),
(3, 4, 1, 1800.00, 1800.00);

INSERT INTO order_item_addons (order_item_id, addon_id, quantity, price) VALUES 
(1, 1, 1, 500.00);

INSERT INTO order_coupons (order_id, coupon_id) VALUES 
(2, 2);

INSERT INTO payments (order_id, amount, method, status, transaction_id) VALUES 
(1, 5515.00, 'card', 'completed', 'TXN-001'),
(2, 3765.00, 'cash', 'pending', NULL),
(3, 2415.00, 'bank_transfer', 'completed', 'TXN-002');

INSERT INTO reviews (user_id, restaurant_id, order_id, menu_id, rating, comment, branch_id) VALUES 
(3, 1, 1, 1, 5, 'Delicious pizza!', 1),
(4, 1, 2, 5, 4, 'Good burger', 2);

INSERT INTO staff (restaurant_id, user_id, role, branch_id) VALUES 
(1, 5, 'kitchen_staff', 1);

INSERT INTO settings (restaurant_id, setting_key, value) VALUES 
(1, 'tax_rate', '5.0'),
(1, 'service_fee', '15.0');

INSERT INTO banners (restaurant_id, title, description, image, link, position, active) VALUES 
(1, 'Weekend Special', '20% off', 'banner1.jpg', '/specials', 'homepage', TRUE),
(1, 'New Menu', 'Try our new items', 'banner2.jpg', '/menu', 'menu', TRUE);

INSERT INTO logs (user_id, action, description) VALUES 
(2, 'login', 'Owner logged in'),
(3, 'order_placed', 'Order QB-0001 placed'),
(1, 'admin_action', 'Updated settings');





1. Restaurants Table (logo column)
Filename: logo.png
Description: Logo for "Mama's Kitchen"
Placeholder URL: https://via.placeholder.com/200x200.png?text=Mama's+Kitchen+Logo
2. Customers Table (image_url column)
Filename: john.jpg
Description: Avatar for "John Doe"
Placeholder URL: https://via.placeholder.com/150x150.png?text=John+Doe
Filename: jane.jpg
Description: Avatar for "Jane Smith"
Placeholder URL: https://via.placeholder.com/150x150.png?text=Jane+Smith
3. Menu Table (image column)
Filename: pizza.jpg
Description: Image for "Pepperoni Pizza"
Placeholder URL: https://via.placeholder.com/400x300.png?text=Pepperoni+Pizza
Filename: veggie.jpg
Description: Image for "Veggie Pizza"
Placeholder URL: https://via.placeholder.com/400x300.png?text=Veggie+Pizza
Filename: burger.jpg
Description: Image for "Classic Burger"
Placeholder URL: https://via.placeholder.com/400x300.png?text=Classic+Burger
Filename: chicken_burger.jpg
Description: Image for "Chicken Burger"
Placeholder URL: https://via.placeholder.com/400x300.png?text=Chicken+Burger
Filename: brownie.jpg
Description: Image for "Chocolate Brownie"
Placeholder URL: https://via.placeholder.com/400x300.png?text=Chocolate+Brownie
4. Banners Table (image column)
Filename: banner1.jpg
Description: Banner for "Weekend Special"
Placeholder URL: https://via.placeholder.com/800x200.png?text=Weekend+Special+20%25+Off
Filename: banner2.jpg
Description: Banner for "New Menu"
Placeholder URL: https://via.placeholder.com/800x200.png?text=New+Menu+Items



CREATE TABLE restaurant_info (
    id                  INT PRIMARY KEY AUTO_INCREMENT,
    name                VARCHAR(255) NOT NULL,
    slogan              VARCHAR(255),
    address             VARCHAR(255),
    city                VARCHAR(100),
    state               VARCHAR(100),
    zip                 VARCHAR(20),
    country             VARCHAR(100),
    phone               VARCHAR(50),
    phone_display       VARCHAR(50), -- e.g., formatted for display
    email               VARCHAR(255),
    whatsapp            VARCHAR(50),
    facebook_url        VARCHAR(255),
    instagram_url       VARCHAR(255),
    tiktok_url          VARCHAR(255),
    google_maps_url     VARCHAR(255),
    logo_url            VARCHAR(255),
    favicon_url         VARCHAR(255),
    is_open_now         TINYINT(1) DEFAULT 1,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by          INT -- user ID if you have admin users
);

-- Usually you only have 1 active row
INSERT INTO restaurant_info (name, address, phone, ...) 
VALUES ('BiteBliss Bistro', '123 Main St...', '+1 555-123-4567', ...);



// Laravel example
$info = DB::table('restaurant_info')->first();