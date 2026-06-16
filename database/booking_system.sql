CREATE DATABASE IF NOT EXISTS mini_booking_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_booking_system;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    guests INT NOT NULL,
    location VARCHAR(80) NOT NULL,
    message TEXT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    cancellation_token VARCHAR(64) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_booking_date (booking_date),
    INDEX idx_status (status),
    INDEX idx_email (email),
    INDEX idx_location (location)
);

INSERT INTO admins (name, email, password_hash) VALUES
('Admin', 'admin@example.com', '$2y$12$v7qj8UwK6/XxY/.KNse5OO2YYgxpaiLG.Z1KdgrDAD8Ec..A/pQKK');

INSERT INTO bookings (name, email, booking_date, booking_time, guests, location, message, status, cancellation_token) VALUES
('Sophie de Vries', 'sophie@example.com', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '18:30:00', 2, 'Window table', 'Window seat if possible.', 'confirmed', SHA2(UUID(), 256)),
('Milan Jansen', 'milan@example.com', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '19:00:00', 4, 'Main room', 'Birthday dinner.', 'pending', SHA2(UUID(), 256)),
('Noah Bakker', 'noah@example.com', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '17:45:00', 1, 'Terrace', NULL, 'cancelled', SHA2(UUID(), 256)),
('Lotte Meijer', 'lotte@example.com', DATE_ADD(CURDATE(), INTERVAL 16 DAY), '20:00:00', 3, 'Main room', 'Vegetarian options preferred.', 'confirmed', SHA2(UUID(), 256)),
('Daan Visser', 'daan@example.com', DATE_ADD(CURDATE(), INTERVAL 20 DAY), '18:00:00', 5, 'Private room', NULL, 'pending', SHA2(UUID(), 256)),
('Emma Smit', 'emma@example.com', DATE_ADD(CURDATE(), INTERVAL 22 DAY), '19:30:00', 2, 'Window table', 'Anniversary dinner.', 'confirmed', SHA2(UUID(), 256)),
('Finn de Jong', 'finn@example.com', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '18:15:00', 6, 'Terrace', NULL, 'pending', SHA2(UUID(), 256)),
('Julia Bakker', 'julia@example.com', DATE_ADD(CURDATE(), INTERVAL 28 DAY), '20:15:00', 1, 'Main room', 'Quiet table if available.', 'cancelled', SHA2(UUID(), 256)),
('Tim Bos', 'tim@example.com', DATE_ADD(CURDATE(), INTERVAL 30 DAY), '19:45:00', 4, 'Private room', NULL, 'confirmed', SHA2(UUID(), 256)),
('Nora Peters', 'nora@example.com', DATE_ADD(CURDATE(), INTERVAL 35 DAY), '17:30:00', 2, 'Main room', 'High chair needed.', 'pending', SHA2(UUID(), 256));
