-- Migration: Add system_settings table
-- Run this SQL to add system settings functionality

USE uniform_inventory;

-- Create system_settings table
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default settings
INSERT INTO system_settings (setting_key, setting_value) VALUES
('school_name', 'Cagayan De Oro College'),
('school_motto', 'PRO DEO ET HUMANITATE'),
('school_founded', '1948'),
('school_address', 'Max Suniel St. Carmen, Cagayan de Oro City, Misamis Oriental, Philippines 9000'),
('school_logo', ''),
('favicon', ''),
('organization_name', 'PHINMA EDUCATION'),
('organization_tagline', 'MAKING LIVES BETTER THROUGH EDUCATION')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

