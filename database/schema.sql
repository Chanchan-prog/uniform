-- School Uniform Inventory Management System
-- Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS uniform_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uniform_inventory;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'student') NOT NULL DEFAULT 'student',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Uniforms table
CREATE TABLE IF NOT EXISTS uniforms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    size VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status ENUM('available', 'out_of_stock', 'discontinued') NOT NULL DEFAULT 'available',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_size (size),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Out/In Uniform Logs table
CREATE TABLE IF NOT EXISTS uniform_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    uniform_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    status ENUM('out', 'in') NOT NULL,
    date_issued DATETIME NOT NULL,
    date_returned DATETIME NULL,
    staff_id INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (uniform_id) REFERENCES uniforms(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_uniform (uniform_id),
    INDEX idx_staff (staff_id),
    INDEX idx_status (status),
    INDEX idx_date_issued (date_issued)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inventory Logs table (for tracking all inventory changes)
CREATE TABLE IF NOT EXISTS inventory_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uniform_id INT NOT NULL,
    action_type ENUM('add', 'update', 'delete', 'issue', 'return') NOT NULL,
    quantity_change INT NOT NULL,
    previous_quantity INT NOT NULL,
    new_quantity INT NOT NULL,
    performed_by INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uniform_id) REFERENCES uniforms(id) ON DELETE CASCADE,
    FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_uniform (uniform_id),
    INDEX idx_action (action_type),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
-- Password hash for 'admin123' using password_hash()
INSERT INTO users (name, username, password, role, status) VALUES
('System Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert sample staff user (password: staff123)
INSERT INTO users (name, username, password, role, status) VALUES
('Staff Member', 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active');

-- Insert sample student user (password: student123)
INSERT INTO users (name, username, password, role, status) VALUES
('Sample Student', 'student', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active');

-- Insert sample uniforms
INSERT INTO uniforms (name, category, size, quantity, price, status) VALUES
('School Shirt', 'Shirt', 'Small', 50, 250.00, 'available'),
('School Shirt', 'Shirt', 'Medium', 75, 250.00, 'available'),
('School Shirt', 'Shirt', 'Large', 60, 250.00, 'available'),
('School Pants', 'Pants', 'Small', 45, 350.00, 'available'),
('School Pants', 'Pants', 'Medium', 70, 350.00, 'available'),
('School Pants', 'Pants', 'Large', 55, 350.00, 'available'),
('School Skirt', 'Skirt', 'Small', 40, 300.00, 'available'),
('School Skirt', 'Skirt', 'Medium', 65, 300.00, 'available'),
('School Skirt', 'Skirt', 'Large', 50, 300.00, 'available');

