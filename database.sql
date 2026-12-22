CREATE DATABASE IF NOT EXISTS eventhub_db;
USE eventhub_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role VARCHAR(30) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Active'
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(150) NOT NULL,
    organizer VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending'
);

-- Sample records for testing. Remove these INSERT statements if your group already has data.
INSERT IGNORE INTO users (name, email, role, status) VALUES
('Rohid', 'rohid4098@gmail.com', 'Attendee', 'Active'),
('Takey', 'takey23@gmail.com', 'Organizer', 'Active'),
('Maheen', 'maheen46@gmail.com', 'Attendee', 'Active');

INSERT IGNORE INTO categories (category_name) VALUES
('Music'), ('Technology'), ('Sports'), ('Workshop'), ('Social'), ('Cultural');

INSERT INTO events (event_name, organizer, event_date, status)
SELECT 'Wedding Program', 'Rohid', '2026-11-25', 'Pending'
WHERE NOT EXISTS (SELECT 1 FROM events WHERE event_name = 'Wedding Program');
INSERT INTO events (event_name, organizer, event_date, status)
SELECT 'Tech Seminar', 'Takey', '2026-11-28', 'Pending'
WHERE NOT EXISTS (SELECT 1 FROM events WHERE event_name = 'Tech Seminar');
INSERT INTO events (event_name, organizer, event_date, status)
SELECT 'Cultural Program', 'Maheen', '2026-12-16', 'Approved'
WHERE NOT EXISTS (SELECT 1 FROM events WHERE event_name = 'Cultural Program');
