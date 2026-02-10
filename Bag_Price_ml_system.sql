-- =====================================
-- DATABASE: Student Bag Price Prediction System
-- =====================================
DROP DATABASE IF EXISTS student_bag_ml_system;
CREATE DATABASE student_bag_ml_system;
USE student_bag_ml_system;

-- =====================================
-- TABLE 0: ADMIN LOGIN
-- =====================================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Long enough for Bcrypt/PHP password_hash
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin (Password is 'admin123' if you used common hashes)
INSERT INTO admin (username, password) VALUES
('mk', '$2y$10$Sp977wmbnA/ojrdKq2Madu3PZmE5y62iRIypWTK8DyZlLTi650Fr6'),
('manka', '$2y$10$Sp977wmbnA/ojrdKq2Madu3PZmE5y62iRIypWTK8DyZlLTi650Fr6');

-- =====================================
-- TABLE 1: STUDENT BAG PRICE PREDICTIONS
-- =====================================
CREATE TABLE student_bag_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50),
    material VARCHAR(50),
    size VARCHAR(20),
    compartments INT,
    laptop_compartment VARCHAR(5), -- 'Yes' or 'No'
    waterproof VARCHAR(5),         -- 'Yes' or 'No'
    style VARCHAR(30),
    color VARCHAR(30),
    weight_capacity_kg DECIMAL(10,2), -- Matches the float values in your dataset
    predicted_price FLOAT DEFAULT NULL, -- This is the 'student_Bag_Price' result
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
