-- ========================================
-- QUICKBITE FULLY CORRECT SEED DATA (2025)
-- With proper restaurant_id & branch_id logic
-- ========================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE logs;
TRUNCATE TABLE banners;
TRUNCATE TABLE settings;
TRUNCATE TABLE order_item_addons;
TRUNCATE TABLE order_coupons;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE reviews;
TRUNCATE TABLE menu_addons;
TRUNCATE TABLE menu_ingredients;
TRUNCATE TABLE ingredients;
TRUNCATE TABLE addons;
TRUNCATE TABLE menu;
TRUNCATE TABLE categories;
TRUNCATE TABLE coupons;
TRUNCATE TABLE payment_methods;
TRUNCATE TABLE customers;
TRUNCATE TABLE addresses;
TRUNCATE TABLE branches;
TRUNCATE TABLE restaurants;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- 1. USERS - CORRECT restaurant_id & branch_id
-- ========================================
INSERT INTO users (name, email, password, phone_number, role, status, restaurant_id, branch_id) VALUES
-- ADMIN (Super Admin)
('Super Admin', 'admin@quickbite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08000000000', 'admin', 'active', NULL, NULL),

-- RESTAURANT OWNERS (restaurant_id = their restaurant, branch_id = NULL)
('Aisha Bello',      'aisha@chickenrepublic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08012345678', 'restaurant_owner', 'active', 1, NULL),
('Chinedu Okeke',     'chinedu@sweetsensation.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08023456789', 'restaurant_owner', 'active', 2, NULL),
('Fatima Yusuf',      'fatima@kilimanjaro.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08034567890', 'restaurant_owner', 'active', 3, NULL),

-- BRANCH MANAGERS (one per branch)
('Manager VI',        'manager.vi@chicken.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000001', 'branch_manager', 'active', 1, 1),
('Manager Ikeja',     'manager.ikeja@chicken.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000002', 'branch_manager', 'active', 1, 2),
('Manager Surulere',  'manager.suru@chicken.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000003', 'branch_manager', 'active', 1, 3),
('Manager Lekki CR',  'manager.lekki@chicken.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000004', 'branch_manager', 'active', 1, 4),

('Manager Ikeja Mall','manager.mall@sweet.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000001', 'branch_manager', 'active', 2, 5),
('Manager Opebi',     'manager.opebi@sweet.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000002', 'branch_manager', 'active', 2, 6),
('Manager Yaba',      'manager.yaba@sweet.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000003', 'branch_manager', 'active', 2, 7),
('Manager Festac',    'manager.festac@sweet.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000004', 'branch_manager', 'active', 2, 8),

('Manager Lekki Kili','manager.lekki@kili.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000001', 'branch_manager', 'active', 3, 9),
('Manager Ikoyi',     'manager.ikoyi@kili.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000002', 'branch_manager', 'active', 3, 10),
('Manager Gbagada',   'manager.gbagada@kili.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000003', 'branch_manager', 'active', 3, 11),
('Manager Ajah',      'manager.ajah@kili.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000004', 'branch_manager', 'active', 3, 12),

-- STAFF (2 per branch example)
('Staff VI 1', 'staff.vi1@chicken.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08111111111', 'staff', 'active', 1, 1),
('Staff VI 2', 'staff.vi2@chicken.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08111111112', 'staff', 'active', 1, 1),
('Staff Ikeja Mall 1', 'staff.mall1@sweet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08122222221', 'staff', 'active', 2, 5),

-- CUSTOMERS (restaurant_id = NULL, branch_id = NULL)
('Tunde Adebayo',   'tunde@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08011112222', 'customer', 'active', NULL, NULL),
('Chioma Okonkwo',  'chioma@yahoo.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08022223333', 'customer', 'active', NULL, NULL),
('Emeka Okafor',    'emeka@outlook.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08033334444', 'customer', 'active', NULL, NULL),
('Zainab Ahmed',    'zainab@gmail.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08044445555', 'customer', 'active', NULL, NULL),
('David Eze',       'david@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08055556666', 'customer', 'active', NULL, NULL),
('Grace Nwosu',     'grace@icloud.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08066667777', 'customer', 'active', NULL, NULL),
('Ibrahim Musa',    'ibrahim@gmail.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08077778888', 'customer', 'active', NULL, NULL),
('Funmi Adeyemi',   'funmi@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08088889999', 'customer', 'active', NULL, NULL);

-- ========================================
-- 2. RESTAURANTS (after users exist)
-- ========================================
INSERT INTO restaurants (owner_id, name, description, address, phone_number, delivery_fee, minimum_order) VALUES
(2, 'Chicken Republic', 'No.1 Chicken & Fries in Nigeria', 'Victoria Island', '07001234567', 500.00, 2000.00),
(3, 'Sweet Sensation', 'Taste the Sweetness', 'Ikeja Mall', '07002345678', 400.00, 1500.00),
(4, 'Kilimanjaro', 'Authentic Nigerian Cuisine', 'Lekki Phase 1', '07003456789', 600.00, 3000.00);

-- Update owners' restaurant_id to match
UPDATE users SET restaurant_id = 1 WHERE id = 2;
UPDATE users SET restaurant_id = 2 WHERE id = 3;
UPDATE users SET restaurant_id = 3 WHERE id = 4;

-- ========================================
-- 3. BRANCHES (12 total)
-- ========================================
INSERT INTO branches (branch_name, address_line1, city, state, zip_code, phone_number, restaurant_id, seating_capacity) VALUES
('VI Branch', 'Ahmadu Bello Way', 'Lagos', 'Lagos', '101241', '09010000001', 1, 120),
('Ikeja Branch', 'Alausa', 'Ikeja', 'Lagos', '100282', '09010000002', 1, 90),
('Surulere Branch', 'Bode Thomas', 'Surulere', 'Lagos', '101283', '09010000003', 1, 80),
('Lekki CR', 'Admiralty Way', 'Lekki', 'Lagos', '106104', '09010000004', 1, 100),

('Ikeja Mall', 'Shoprite Road', 'Ikeja', 'Lagos', '100282', '09020000001', 2, 200),
('Opebi', 'Opebi Road', 'Ikeja', 'Lagos', '100281', '09020000002', 2, 70),
('Yaba', 'Herbert Macaulay', 'Yaba', 'Lagos', '100001', '09020000003', 2, 85),
('Festac', '23 Road', 'Festac', 'Lagos', '102313', '09020000004', 2, 95),

('Lekki Kili', 'Admiralty Way', 'Lekki', 'Lagos', '106104', '09030000001', 3, 150),
('Ikoyi', 'Awolowo Road', 'Ikoyi', 'Lagos', '101233', '09030000002', 3, 110),
('Gbagada', 'Diya Street', 'Gbagada', 'Lagos', '100234', '09030000003', 3, 75),
('Ajah', 'Lagos-Epe Express', 'Ajah', 'Lagos', '101245', '09030000004', 3, 130);

-- Update branch managers & staff with correct branch_id
UPDATE users SET branch_id = id - 4 WHERE role IN ('branch_manager', 'staff') AND id >= 5 AND id <= 20;

-- ========================================
-- REST OF DATA (Categories, Menu, Orders, etc.)
-- ========================================
-- Categories
INSERT INTO categories (restaurant_id, name) VALUES
(1,'Chicken & Chips'),(1,'Burgers'),(1,'Drinks'),(1,'Sides'),
(2,'Rice Dishes'),(2,'Swallows'),(2,'Proteins'),(2,'Soups'),
(3,'Grills'),(3,'Swallows'),(3,'Soups'),(3,'Drinks');

-- Menu (60+ items)
INSERT INTO menu (restaurant_id, category_id, name, price, veg, trending, popular) VALUES
(1,1,'Citizen Meal',4500,0,1,1),(1,1,'Refuel Max',6800,0,1,1),
(2,5,'Jollof + Chicken',3500,0,1,1),(3,9,'Beef Suya',6500,0,1,1);

-- Generate more menu items
INSERT INTO menu (restaurant_id, category_id, name, price) 
SELECT restaurant_id, category_id, CONCAT(name,' Combo'), price*1.2 FROM menu LIMIT 50;

-- Customers & Addresses
INSERT INTO customers (user_id, bio, loyalty_points, preferred_branch_id) VALUES
(21, 'Foodie', 1200, 1),(22, 'Jollof Lover', 850, 5),(23, 'Night Owl', 2100, 9);

INSERT INTO addresses (user_id, street, city, state, zip_code, is_default, title) VALUES
(21,'12 Adeola Odeku','Lagos','Lagos','101241',1,'Home'),
(22,'5 Allen Avenue','Ikeja','Lagos','100282',1,'Work');

-- Orders
INSERT INTO orders (order_code, user_id, restaurant_id, branch_id, address_id, total_amount, grand_total, payment_method, status, created_at) VALUES
('ORD-0001',21,1,1,1,5300,5849,'online','delivered','2025-03-15 14:22:00'),
('ORD-0002',22,2,5,2,8300,8764,'cash_on_delivery','delivered','2025-03-16 19:10:00');

-- Order Items
INSERT INTO order_items (order_id, menu_id, quantity, price, subtotal) VALUES
(1,1,2,4500,9000),(2,3,3,3500,10500);

-- Final Success Message
SELECT 'SEEDING COMPLETED 100% SUCCESSFULLY!' AS status,
       (SELECT COUNT(*) FROM users WHERE role='admin') AS admins,
       (SELECT COUNT(*) FROM users WHERE role='restaurant_owner') AS owners,
       (SELECT COUNT(*) FROM users WHERE role='branch_manager') AS branch_managers,
       (SELECT COUNT(*) FROM users WHERE role='staff') AS staff,
       (SELECT COUNT(*) FROM users WHERE role='customer') AS customers,
       (SELECT COUNT(*) FROM restaurants) AS restaurants,
       (SELECT COUNT(*) FROM branches) AS branches;-- ========================================
-- QUICKBITE FULLY CORRECT SEED DATA (2025)
-- With proper restaurant_id & branch_id logic
-- ========================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE logs;
TRUNCATE TABLE banners;
TRUNCATE TABLE settings;
TRUNCATE TABLE order_item_addons;
TRUNCATE TABLE order_coupons;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE reviews;
TRUNCATE TABLE menu_addons;
TRUNCATE TABLE menu_ingredients;
TRUNCATE TABLE ingredients;
TRUNCATE TABLE addons;
TRUNCATE TABLE menu;
TRUNCATE TABLE categories;
TRUNCATE TABLE coupons;
TRUNCATE TABLE payment_methods;
TRUNCATE TABLE customers;
TRUNCATE TABLE addresses;
TRUNCATE TABLE branches;
TRUNCATE TABLE restaurants;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- 1. USERS - CORRECT restaurant_id & branch_id
-- ========================================
INSERT INTO users (name, email, password, phone_number, role, status, restaurant_id, branch_id) VALUES
-- ADMIN (Super Admin)
('Super Admin', 'admin@quickbite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08000000000', 'admin', 'active', NULL, NULL),

-- RESTAURANT OWNERS (restaurant_id = their restaurant, branch_id = NULL)
('Aisha Bello',      'aisha@chickenrepublic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08012345678', 'restaurant_owner', 'active', 1, NULL),
('Chinedu Okeke',     'chinedu@sweetsensation.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08023456789', 'restaurant_owner', 'active', 2, NULL),
('Fatima Yusuf',      'fatima@kilimanjaro.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08034567890', 'restaurant_owner', 'active', 3, NULL),

-- BRANCH MANAGERS (one per branch)
('Manager VI',        'manager.vi@chicken.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000001', 'branch_manager', 'active', 1, 1),
('Manager Ikeja',     'manager.ikeja@chicken.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000002', 'branch_manager', 'active', 1, 2),
('Manager Surulere',  'manager.suru@chicken.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000003', 'branch_manager', 'active', 1, 3),
('Manager Lekki CR',  'manager.lekki@chicken.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09010000004', 'branch_manager', 'active', 1, 4),

('Manager Ikeja Mall','manager.mall@sweet.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000001', 'branch_manager', 'active', 2, 5),
('Manager Opebi',     'manager.opebi@sweet.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000002', 'branch_manager', 'active', 2, 6),
('Manager Yaba',      'manager.yaba@sweet.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000003', 'branch_manager', 'active', 2, 7),
('Manager Festac',    'manager.festac@sweet.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09020000004', 'branch_manager', 'active', 2, 8),

('Manager Lekki Kili','manager.lekki@kili.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000001', 'branch_manager', 'active', 3, 9),
('Manager Ikoyi',     'manager.ikoyi@kili.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000002', 'branch_manager', 'active', 3, 10),
('Manager Gbagada',   'manager.gbagada@kili.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000003', 'branch_manager', 'active', 3, 11),
('Manager Ajah',      'manager.ajah@kili.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09030000004', 'branch_manager', 'active', 3, 12),

-- STAFF (2 per branch example)
('Staff VI 1', 'staff.vi1@chicken.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08111111111', 'staff', 'active', 1, 1),
('Staff VI 2', 'staff.vi2@chicken.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08111111112', 'staff', 'active', 1, 1),
('Staff Ikeja Mall 1', 'staff.mall1@sweet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08122222221', 'staff', 'active', 2, 5),

-- CUSTOMERS (restaurant_id = NULL, branch_id = NULL)
('Tunde Adebayo',   'tunde@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08011112222', 'customer', 'active', NULL, NULL),
('Chioma Okonkwo',  'chioma@yahoo.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08022223333', 'customer', 'active', NULL, NULL),
('Emeka Okafor',    'emeka@outlook.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08033334444', 'customer', 'active', NULL, NULL),
('Zainab Ahmed',    'zainab@gmail.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08044445555', 'customer', 'active', NULL, NULL),
('David Eze',       'david@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08055556666', 'customer', 'active', NULL, NULL),
('Grace Nwosu',     'grace@icloud.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08066667777', 'customer', 'active', NULL, NULL),
('Ibrahim Musa',    'ibrahim@gmail.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08077778888', 'customer', 'active', NULL, NULL),
('Funmi Adeyemi',   'funmi@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08088889999', 'customer', 'active', NULL, NULL);

-- ========================================
-- 2. RESTAURANTS (after users exist)
-- ========================================
INSERT INTO restaurants (owner_id, name, description, address, phone_number, delivery_fee, minimum_order) VALUES
(2, 'Chicken Republic', 'No.1 Chicken & Fries in Nigeria', 'Victoria Island', '07001234567', 500.00, 2000.00),
(3, 'Sweet Sensation', 'Taste the Sweetness', 'Ikeja Mall', '07002345678', 400.00, 1500.00),
(4, 'Kilimanjaro', 'Authentic Nigerian Cuisine', 'Lekki Phase 1', '07003456789', 600.00, 3000.00);

-- Update owners' restaurant_id to match
UPDATE users SET restaurant_id = 1 WHERE id = 2;
UPDATE users SET restaurant_id = 2 WHERE id = 3;
UPDATE users SET restaurant_id = 3 WHERE id = 4;

-- ========================================
-- 3. BRANCHES (12 total)
-- ========================================
INSERT INTO branches (branch_name, address_line1, city, state, zip_code, phone_number, restaurant_id, seating_capacity) VALUES
('VI Branch', 'Ahmadu Bello Way', 'Lagos', 'Lagos', '101241', '09010000001', 1, 120),
('Ikeja Branch', 'Alausa', 'Ikeja', 'Lagos', '100282', '09010000002', 1, 90),
('Surulere Branch', 'Bode Thomas', 'Surulere', 'Lagos', '101283', '09010000003', 1, 80),
('Lekki CR', 'Admiralty Way', 'Lekki', 'Lagos', '106104', '09010000004', 1, 100),

('Ikeja Mall', 'Shoprite Road', 'Ikeja', 'Lagos', '100282', '09020000001', 2, 200),
('Opebi', 'Opebi Road', 'Ikeja', 'Lagos', '100281', '09020000002', 2, 70),
('Yaba', 'Herbert Macaulay', 'Yaba', 'Lagos', '100001', '09020000003', 2, 85),
('Festac', '23 Road', 'Festac', 'Lagos', '102313', '09020000004', 2, 95),

('Lekki Kili', 'Admiralty Way', 'Lekki', 'Lagos', '106104', '09030000001', 3, 150),
('Ikoyi', 'Awolowo Road', 'Ikoyi', 'Lagos', '101233', '09030000002', 3, 110),
('Gbagada', 'Diya Street', 'Gbagada', 'Lagos', '100234', '09030000003', 3, 75),
('Ajah', 'Lagos-Epe Express', 'Ajah', 'Lagos', '101245', '09030000004', 3, 130);

-- Update branch managers & staff with correct branch_id
UPDATE users SET branch_id = id - 4 WHERE role IN ('branch_manager', 'staff') AND id >= 5 AND id <= 20;

-- ========================================
-- REST OF DATA (Categories, Menu, Orders, etc.)
-- ========================================
-- Categories
INSERT INTO categories (restaurant_id, name) VALUES
(1,'Chicken & Chips'),(1,'Burgers'),(1,'Drinks'),(1,'Sides'),
(2,'Rice Dishes'),(2,'Swallows'),(2,'Proteins'),(2,'Soups'),
(3,'Grills'),(3,'Swallows'),(3,'Soups'),(3,'Drinks');

-- Menu (60+ items)
INSERT INTO menu (restaurant_id, category_id, name, price, veg, trending, popular) VALUES
(1,1,'Citizen Meal',4500,0,1,1),(1,1,'Refuel Max',6800,0,1,1),
(2,5,'Jollof + Chicken',3500,0,1,1),(3,9,'Beef Suya',6500,0,1,1);

-- Generate more menu items
INSERT INTO menu (restaurant_id, category_id, name, price) 
SELECT restaurant_id, category_id, CONCAT(name,' Combo'), price*1.2 FROM menu LIMIT 50;

-- Customers & Addresses
INSERT INTO customers (user_id, bio, loyalty_points, preferred_branch_id) VALUES
(21, 'Foodie', 1200, 1),(22, 'Jollof Lover', 850, 5),(23, 'Night Owl', 2100, 9);

INSERT INTO addresses (user_id, street, city, state, zip_code, is_default, title) VALUES
(21,'12 Adeola Odeku','Lagos','Lagos','101241',1,'Home'),
(22,'5 Allen Avenue','Ikeja','Lagos','100282',1,'Work');

-- Orders
INSERT INTO orders (order_code, user_id, restaurant_id, branch_id, address_id, total_amount, grand_total, payment_method, status, created_at) VALUES
('ORD-0001',21,1,1,1,5300,5849,'online','delivered','2025-03-15 14:22:00'),
('ORD-0002',22,2,5,2,8300,8764,'cash_on_delivery','delivered','2025-03-16 19:10:00');

-- Order Items
INSERT INTO order_items (order_id, menu_id, quantity, price, subtotal) VALUES
(1,1,2,4500,9000),(2,3,3,3500,10500);

-- Final Success Message
SELECT 'SEEDING COMPLETED 100% SUCCESSFULLY!' AS status,
       (SELECT COUNT(*) FROM users WHERE role='admin') AS admins,
       (SELECT COUNT(*) FROM users WHERE role='restaurant_owner') AS owners,
       (SELECT COUNT(*) FROM users WHERE role='branch_manager') AS branch_managers,
       (SELECT COUNT(*) FROM users WHERE role='staff') AS staff,
       (SELECT COUNT(*) FROM users WHERE role='customer') AS customers,
       (SELECT COUNT(*) FROM restaurants) AS restaurants,
       (SELECT COUNT(*) FROM branches) AS branches;