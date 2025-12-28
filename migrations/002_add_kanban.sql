-- Add board_status for Kanban functionality
ALTER TABLE tasks ADD COLUMN IF NOT EXISTS board_status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo';
ALTER TABLE tasks ADD INDEX IF NOT EXISTS idx_board (board_status);
