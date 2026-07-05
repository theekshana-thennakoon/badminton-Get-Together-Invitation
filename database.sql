CREATE DATABASE IF NOT EXISTS badminton_event CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE badminton_event;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Default admin: admin / admin123
INSERT IGNORE INTO admins (username, password_hash) VALUES ('admin', '$2y$10$wOa8b0.Cg.tXv4eS3nL0x.V4M.Lh5ZzG/1G8xHhLg3p7n5UeO8.K');

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES 
('max_participants', '80'),
('registration_open', '1'),
('event_date', '2026-07-15 09:00:00');

CREATE TABLE IF NOT EXISTS participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    batch VARCHAR(50),
    status ENUM('Registered', 'Cancelled') DEFAULT 'Registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT NOT NULL,
    check_in_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);
