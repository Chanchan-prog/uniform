-- Migration: Add password reset fields to users table
-- Run this SQL to add password reset functionality

USE uniform_inventory;

-- Add password reset token and expiry columns
ALTER TABLE users 
ADD COLUMN reset_token VARCHAR(255) NULL AFTER password,
ADD COLUMN reset_token_expiry DATETIME NULL AFTER reset_token,
ADD INDEX idx_reset_token (reset_token);

