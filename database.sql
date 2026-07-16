-- ================================================
-- SIMPLE INVENTORY MANAGEMENT SYSTEM - DATABASE
-- Only 2 roles: owner and staff (owner creates staff)
-- Import this file in phpMyAdmin (Import tab)
-- ================================================

CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- ------------------------------------------------
-- Table: users
-- role = owner -> full access, can create staff
-- role = staff -> can only add/view/edit products
-- ------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('owner', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------
-- Table: categories
-- ------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description VARCHAR(255)
);

-- ------------------------------------------------
-- Table: products
-- ------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category_id INT,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    reorder_level INT NOT NULL DEFAULT 5,
    supplier VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ================================================
-- DEFAULT OWNER ACCOUNT
-- username: owner   password: admin123
-- ================================================
INSERT INTO users (username, password, full_name, role) VALUES
('owner', '$2y$10$EMmuACm6wFkBbGL8mMj2EugNaytt2zWV2RDhlFfoWx0qjDT6sJFxW', 'Shop Owner', 'owner');

-- Sample data (optional, for testing)
INSERT INTO categories (category_name, description) VALUES
('Electronics', 'Electronic items and gadgets'),
('Stationery', 'Office and school supplies');

INSERT INTO products (product_name, category_id, quantity, price, reorder_level, supplier) VALUES
('Laptop', 1, 10, 55000.00, 3, 'ABC Traders'),
('Ball Pen (Box)', 2, 50, 150.00, 10, 'XYZ Suppliers');
