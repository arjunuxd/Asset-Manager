-- ============================================
-- Asset Management System - Database Setup
-- College Mini Project
-- ============================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS asset_manager;
USE asset_manager;

-- ============================================
-- Table 1: assets
-- Stores all asset records
-- ============================================
CREATE TABLE IF NOT EXISTS assets (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100)  NOT NULL,
    status VARCHAR(20)   NOT NULL DEFAULT 'Available'
    -- status values: 'Available' or 'In Use'
);

-- ============================================
-- Table 2: transactions
-- Tracks asset assignment and return history
-- ============================================
CREATE TABLE IF NOT EXISTS transactions (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    asset_id      INT          NOT NULL,
    user_name     VARCHAR(100) NOT NULL,
    assigned_date DATE         NOT NULL,
    return_date   DATE         DEFAULT NULL,
    -- return_date is NULL while asset is still in use
    FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
);

-- ============================================
-- Sample Data (optional, for testing)
-- ============================================
INSERT INTO assets (name, status) VALUES
    ('Dell Laptop #1',      'Available'),
    ('Projector - Hall A',  'Available'),
    ('HP Printer',          'Available'),
    ('iPad Pro',            'Available'),
    ('Arduino Kit',         'Available');