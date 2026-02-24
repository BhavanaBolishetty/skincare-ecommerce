-- ============================================
-- DATABASE: shop_db
-- ============================================

CREATE DATABASE IF NOT EXISTS shop_db;
USE shop_db;

-- ============================================
-- USERS TABLE
-- ============================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (id, name, email, password) VALUES
(4, 'bhavitha', 'bhavitha@gmail.com', '5efcb0ca79842bc4274cf0d87e7aa366eb8bdaa8'),
(5, 'sulthan', 'sulthan@gmail.com', '2aa51aa786292a9a1752356545a21fd7ee49feaa'),
(6, 'Kendrick', 'kendrick@gmail.com', '7ba572f87fc4a67b4680b1305a3b516df9b9e777');


-- ============================================
-- ADMINS TABLE
-- ============================================

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admins VALUES
(1, 'bhavana', 'd6e16878314127a165e8c0fc7aac59ff73e09502'),
(2, 'candace', 'c100a4832117fa2311261a5ab54fb0a24fe88fe0'),
(3, 'sultan', '10666fe42e37a67c30781da9263127054246c973');


-- ============================================
-- PRODUCTS TABLE
-- ============================================

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    details VARCHAR(500),
    price DECIMAL(10,2),
    image_01 VARCHAR(255),
    image_02 VARCHAR(255),
    image_03 VARCHAR(255),
    stock INT DEFAULT 0 CHECK (stock >= 0)
);

INSERT INTO products VALUES
(2, 'Coffee Body Scrub', 'Exfoliates dead skin and improves circulation.', 11.99, 'coffee body scrub.jpg', 'coffee body scrub 2.jpg', 'coffee body scrub 3.jpg', 3),
(3, 'Clay Face Mask', 'Detoxifies and refreshes oily skin', 9.00, 'clay mask.jpg', 'clay mask 2.jpg', 'clay mask 3.jpg', 3),
(4, 'SPF 50 Sunscreen', 'Broad-spectrum protection against UV rays', 10.00, 'spf sunscreen.jpg', 'spf suncreen 2.jpg', 'spf sunscreen 3.jpg', 0),
(5, 'Hydrating Sheet Mask', 'Infuses skin with moisture and glow.', 5.00, 'Hydrating Sheet Mask.jpg', 'Hydrating Sheet Mask 2.jpg', 'Hydrating Sheet Mask 3.jpg', 2),
(6, 'Hyaluronic Acid Moisturize', 'Deeply hydrates and nourishes skin.', 13.99, 'Hyaluronic Acid Moisturizer.jpg', 'Hyaluronic Acid Moisturizer 2.jpg', 'Hyaluronic Acid Moisturizer 3.jpg', 4),
(7, 'Vitamin C Serum', 'Brightens skin and reduces dark spots.', 16.00, 'vitamin c serum.jpg', 'vitamin c serum 2.jpg', 'vitamin c serum 3.jpg', 3),
(8, 'Niacinamide + Zinc Serum', 'Reduces acne and minimizes pores.', 15.00, 'niacinamide.jpg', 'niacinamide 2.jpg', 'niacinamide 3.jpg', 4),
(9, 'AHA BHA Exfoliating Toner', 'Gently exfoliates and unclogs pores.', 12.99, 'exfoliating spray.jpg', 'exfoliating spray 2.jpg', 'exfoliating spray 3.jpg', 2),
(10, 'Aloe Vera Gel', 'Soothes irritated skin and provides hydration.', 7.00, 'alovera.jpg', 'alovera 2.jpg', 'alovera 3.jpg', 5),
(11, 'Retinol Anti-Aging Serum', 'Reduces fine lines and improves skin texture.', 20.99, 'retinol.jpg', 'retinol 2.jpg', 'retinol 3.jpg', 3);


-- ============================================
-- CART TABLE
-- ============================================

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    pid INT,
    name VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT CHECK (quantity > 0),
    image VARCHAR(255),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pid) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO cart VALUES
(15, 4, 3, 'Clay Face Mask', 9.00, 3, 'clay mask.jpg');


-- ============================================
-- WISHLIST TABLE
-- ============================================

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    pid INT,
    name VARCHAR(100),
    price DECIMAL(10,2),
    image VARCHAR(255),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pid) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO wishlist VALUES
(5, 5, 8, 'Niacinamide + Zinc Serum', 15.00, 'niacinamide.jpg'),
(6, 4, 4, 'SPF 50 Sunscreen', 10.00, 'spf sunscreen.jpg');


-- ============================================
-- ORDERS TABLE
-- ============================================

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    number VARCHAR(20),
    email VARCHAR(100),
    method VARCHAR(50),
    address VARCHAR(500),
    total_products VARCHAR(1000),
    total_price DECIMAL(10,2),
    placed_on DATE DEFAULT CURRENT_TIMESTAMP,
    payment_status VARCHAR(50) DEFAULT 'pending',

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- ============================================
-- PAYMENT TABLE
-- ============================================

CREATE TABLE payment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNIQUE,
    customer_id INT,
    amount DECIMAL(10,2),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('Pending','Completed','Failed','Refunded') DEFAULT 'Pending',
    transaction_id VARCHAR(100) UNIQUE,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
);


-- ============================================
-- SHIPPING TABLE
-- ============================================

CREATE TABLE shipping (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNIQUE,
    customer_id INT,
    shipping_address VARCHAR(255),
    shipping_cost DECIMAL(10,2) CHECK (shipping_cost >= 0),
    shipping_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    tracking_number VARCHAR(100) UNIQUE,
    status ENUM('Pending','Shipped','Delivered','Returned') DEFAULT 'Pending',

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
);


-- ============================================
-- MESSAGES TABLE
-- ============================================

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    email VARCHAR(100),
    number VARCHAR(20),
    message VARCHAR(500),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);



-- =====================================================
-- INDEXES (Performance improvement)
-- =====================================================

CREATE INDEX idx_products_name ON products(name);

CREATE INDEX idx_cart_user_id ON cart(user_id);
CREATE INDEX idx_cart_pid ON cart(pid);

CREATE INDEX idx_wishlist_user_id ON wishlist(user_id);
CREATE INDEX idx_wishlist_pid ON wishlist(pid);

CREATE INDEX idx_orders_user_id ON orders(user_id);

CREATE INDEX idx_messages_user_id ON messages(user_id);

CREATE INDEX idx_payment_customer_id ON payment(customer_id);

CREATE INDEX idx_shipping_customer_id ON shipping(customer_id);


-- =====================================================
-- ADD CREATED_AT TIMESTAMP 
-- =====================================================

ALTER TABLE users 
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE orders 
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE messages 
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE cart 
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;


-- =====================================================
-- VIEW 
-- =====================================================

CREATE OR REPLACE VIEW order_summary AS
SELECT 
    orders.id AS order_id,
    users.name AS customer_name,
    users.email,
    orders.total_price,
    orders.payment_status,
    orders.placed_on
FROM orders
JOIN users ON orders.user_id = users.id;


-- =====================================================
-- TRIGGER: Prevent Negative Stock
-- =====================================================

DELIMITER $$

CREATE OR REPLACE TRIGGER prevent_negative_stock
BEFORE UPDATE ON products
FOR EACH ROW
BEGIN
    IF NEW.stock < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: Stock cannot be negative';
    END IF;
END$$

DELIMITER ;


-- =====================================================
-- TRIGGER: Reduce stock after order placed
-- =====================================================

DELIMITER $$

CREATE OR REPLACE TRIGGER reduce_stock_after_order
AFTER INSERT ON orders
FOR EACH ROW
BEGIN
    UPDATE products p
    JOIN cart c ON p.id = c.pid
    SET p.stock = p.stock - c.quantity
    WHERE c.user_id = NEW.user_id;
END$$

DELIMITER ;


-- =====================================================
-- STORED PROCEDURE: Add to Cart
-- =====================================================

DELIMITER $$

CREATE OR REPLACE PROCEDURE AddToCart(
    IN p_user_id INT,
    IN p_pid INT,
    IN p_name VARCHAR(100),
    IN p_price DECIMAL(10,2),
    IN p_quantity INT,
    IN p_image VARCHAR(100)
)
BEGIN

    INSERT INTO cart(user_id, pid, name, price, quantity, image)
    VALUES(p_user_id, p_pid, p_name, p_price, p_quantity, p_image);

END$$

DELIMITER ;


-- =====================================================
-- STORED PROCEDURE: Place Order
-- =====================================================

DELIMITER $$

CREATE OR REPLACE PROCEDURE PlaceOrder(
    IN p_user_id INT,
    IN p_name VARCHAR(50),
    IN p_number VARCHAR(15),
    IN p_email VARCHAR(100),
    IN p_method VARCHAR(50),
    IN p_address VARCHAR(255),
    IN p_total_products VARCHAR(1000),
    IN p_total_price DECIMAL(10,2)
)
BEGIN

    INSERT INTO orders(
        user_id,
        name,
        number,
        email,
        method,
        address,
        total_products,
        total_price
    )
    VALUES(
        p_user_id,
        p_name,
        p_number,
        p_email,
        p_method,
        p_address,
        p_total_products,
        p_total_price
    );

    DELETE FROM cart WHERE user_id = p_user_id;

END$$

DELIMITER ;


-- =====================================================
-- STORED PROCEDURE: Update Payment Status
-- =====================================================

DELIMITER $$

CREATE OR REPLACE PROCEDURE UpdatePaymentStatus(
    IN p_order_id INT,
    IN p_status VARCHAR(20)
)
BEGIN

    UPDATE orders
    SET payment_status = p_status
    WHERE id = p_order_id;

END$$

DELIMITER ;


-- =====================================================
-- STORED PROCEDURE: Update Shipping Status
-- =====================================================

DELIMITER $$

CREATE OR REPLACE PROCEDURE UpdateShippingStatus(
    IN p_order_id INT,
    IN p_status VARCHAR(20)
)
BEGIN

    UPDATE shipping
    SET status = p_status
    WHERE order_id = p_order_id;

END$$

DELIMITER ;


-- =====================================================
-- CONSTRAINTS
-- =====================================================

ALTER TABLE cart
ADD CONSTRAINT chk_cart_quantity CHECK (quantity > 0);

ALTER TABLE products
ADD CONSTRAINT chk_product_stock CHECK (stock >= 0);

ALTER TABLE shipping
ADD CONSTRAINT chk_shipping_cost CHECK (shipping_cost >= 0);

