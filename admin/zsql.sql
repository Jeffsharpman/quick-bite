CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(255) NOT NULL,
    email         VARCHAR(255) UNIQUE NOT NULL,
    phone_number  VARCHAR(50),
    address       TEXT,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'restaurant', 'admin') DEFAULT 'customer',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu Items
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(300) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    category VARCHAR(50),
    delivery_time VARCHAR(20) DEFAULT '25-35 min',
    veg TINYINT(1) DEFAULT 1,
    trending TINYINT(1) DEFAULT 0,
    popular TINYINT(1) DEFAULT 0,
    favorite TINYINT(1) DEFAULT 0,
    active TINYINT(1) DEFAULT 1
);      

ALTER TABLE menu 
MODIFY description VARCHAR(300),
ADD COLUMN delivery_time VARCHAR(20) DEFAULT '25-35 min' AFTER category;

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    customer_name VARCHAR(100),
    phone VARCHAR(15),
    address TEXT,
    items JSON,
    total DECIMAL(10,2),
    payment_method ENUM('online', 'cod', 'card_on_delivery'),
    status ENUM('New', 'Accepted', 'Preparing', 'Ready', 'Out for Delivery', 'Delivered', 'Cancelled') DEFAULT 'New',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert Admin User (email: admin@quickbite.com, password: admin123)
INSERT INTO users (name, email, phone, password, role) 
VALUES ('Admin', 'admin@quickbite.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample Menu Items
INSERT INTO menu (name, price, category, veg) VALUES
('Margherita Pizza', 299.00, 'pizza', 1),
('Pepperoni Pizza', 399.00, 'pizza', 0),
('Garlic Bread', 129.00, 'sides', 1),
('French Fries', 99.00, 'sides', 1),
('Coke 500ml', 60.00, 'drinks', 1);


-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id VARCHAR(20),
    rating TINYINT(1) CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT,
    photo VARCHAR(255) DEFAULT NULL,
    active TINYINT(1) DEFAULT 1,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Add index for faster queries
CREATE INDEX idx_status ON reviews(status);
CREATE INDEX idx_rating ON reviews(rating);


// Assuming $row comes from your query
$badge = '';
if ($row['trending'] == 1) $badge = '<div class="badge trending">Trending</div>';
elseif ($row['popular'] == 1) $badge = '<div class="badge popular">Popular</div>';
elseif ($row['favorite'] == 1) $badge = '<div class="badge favorite">Favorite</div>';

$vegClass = $row['veg'] ? 'veg' : 'nonveg';
$vegSymbol = $row['veg'] ? '●' : '▲';

$discountBadge = ($row['discount_percent'] > 0) ? 
    '<div class="discount-badge">-'.$row['discount_percent'].'%</div>' : '';
?>




CREATE TABLE orders (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    order_code    VARCHAR(20) UNIQUE NOT NULL,
    user_id       INT NOT NULL,
    total_amount  DECIMAL(10,2) NOT NULL,
    delivery_fee  DECIMAL(10,2) DEFAULT 49.00,
    service_fee   DECIMAL(10,2) DEFAULT 15.00,
    tax           DECIMAL(10,2) NOT NULL,
    total         DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod','online') DEFAULT 'cod',
    status        ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    menu_id     INT NOT NULL,
    menu_name   VARCHAR(255) NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    quantity    INT DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

 


INSERT INTO reviews (user_id, order_id, rating, review_text, photo, status) VALUES

-- Customer 1: Ahmad Rizki (user_id = 1)
(1, 'ORD202511001', 5, 'Makanannya enak banget, porsi banyak, pengemasan rapi. Langsung jadi langganan!', 'reviews/ahmad_nasipadang.jpg', 'approved'),
(1, 'ORD202511027', 4, 'Ayam gepreknya mantap, tapi sambalnya kurang pedas buat saya.', NULL, 'approved'),

-- Customer 2: Siti Nurhaliza (user_id = 2)
(2, 'ORD202511002', 5, 'Sate taichan paling juicy yang pernah saya coba! Recommended!', 'reviews/siti_satetaichan.jpg', 'approved'),
(2, 'ORD202511015', 3, 'Nasi uduknya biasa aja, lauknya kurang variasi.', NULL, 'pending'),

-- Customer 3: Budi Santoso (user_id = 3)
(3, 'ORD202511003', 5, 'Bakso uratnya gede-gede, kuahnya gurih. 10/10 akan order lagi.', 'reviews/budi_bakso.jpg', 'approved'),
(3, 'ORD202511029', 2, 'Pesanan salah semua, minta bakso biasa malah dikirim bakso beranak. Kecewa.', 'reviews/budi_wrongorder.jpg', 'approved'),

-- Customer 4: Dewi Lestari (user_id = 4)
(4, 'ORD202511004', 5, 'Salad buah segar banget, porsi besar, saosnya pas. Perfect!', 'reviews/dewi_saladbuah.jpg', 'approved'),
(4, 'ORD202511022', 4, 'Mie ayamnya enak, tapi mie-nya agak kelembekan selera saya.', NULL, 'pending'),

-- Customer 5: Rudi Hartono (user_id = 5)
(5, 'ORD202511005', 5, 'Martabak manis spesial keju coklatnya meleleh semua, terbaik!', 'reviews/rudi_martabak.jpg', 'approved'),
(5, 'ORD202511018', 1, 'Pesanan datang 1 jam terlambat dan sudah dingin semua. Sangat mengecewakan.', NULL, 'approved');


INSERT INTO users (name, email, phone_number, address, password, role, created_at) VALUES
('Ahmad Rizki',        'ahmad@example.com',   '081234567890', 'Jl. Sudirman No. 123, Jakarta',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', NOW()),
('Siti Nurhaliza',     'siti@example.com',     '081234567891', 'Jl. Thamrin No. 45, Bandung',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', NOW()),
('Budi Santoso',       'budi@example.com',     '081234567892', 'Jl. Gatot Subroto No. 78, Surabaya', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', NOW()),
('Dewi Lestari',       'dewi@example.com',     '081234567893', 'Jl. Malioboro No. 56, Yogyakarta', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', NOW()),
('Rudi Hartono',       'rudi@example.com',     '081234567894', 'Jl. Ahmad Yani No. 89, Medan',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', NOW());



INSERT INTO users (name, email, phone_number, address, password, role, created_at) VALUES
('Admin',        'admin@gmail.com',   '081234567890', 'Jl. Sudirman No. 123, Jakarta',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW()),


UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';