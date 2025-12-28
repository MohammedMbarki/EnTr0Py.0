-- Migration script to add new columns to existing tasks table
-- Run this if you already have data in your tasks table

ALTER TABLE tasks 
ADD COLUMN IF NOT EXISTS priority ENUM('basse', 'moyenne', 'haute') DEFAULT 'moyenne' AFTER status,
ADD COLUMN IF NOT EXISTS category VARCHAR(50) AFTER priority,
ADD COLUMN IF NOT EXISTS deleted_at TIMESTAMP NULL AFTER due_date;

-- Add indexes for better performance
ALTER TABLE tasks 
ADD INDEX IF NOT EXISTS idx_status (status),
ADD INDEX IF NOT EXISTS idx_deleted (deleted_at);
