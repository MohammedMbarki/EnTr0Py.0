-- Quick fix for board_status
ALTER TABLE tasks ADD COLUMN board_status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo';
ALTER TABLE tasks ADD INDEX idx_board (board_status);
