-- Database Creation
CREATE DATABASE IF NOT EXISTS chakula_chap_pos;
USE chakula_chap_pos;

-- Table: users
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('cashier', 'kitchen_staff', 'store_manager', 'administrator', 'executive') NOT NULL
);

-- Table: products
CREATE TABLE products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(150) NOT NULL,
    price FLOAT NOT NULL,
    stock_quantity INT NOT NULL
);

-- Table: orders
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount FLOAT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    INDEX idx_user_id (user_id)
);

-- Table: order_items
CREATE TABLE order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
);

-- Seed Data
-- Note: Passwords are listed as 'password123' hashed with SHA-256 as per Section 7.1
INSERT INTO users (username, password, role) VALUES
('cashier01', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'cashier'),
('kitchen01', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'kitchen_staff'),
('manager01', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'store_manager'),
('admin01', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'administrator'),
('exec01', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'executive');

INSERT INTO products (product_name, price, stock_quantity) VALUES
('Burger Beef', 350, 50),
('Soda', 50, 100),
('Chips Large', 200, 60),
('Chips Small', 100, 80),
('Water', 30, 150);
