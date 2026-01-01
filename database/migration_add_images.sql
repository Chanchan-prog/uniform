-- Migration: Add image field to uniforms table
-- Run this SQL to add image upload functionality

USE uniform_inventory;

-- Add image column to uniforms table
ALTER TABLE uniforms 
ADD COLUMN image VARCHAR(255) NULL AFTER description;

