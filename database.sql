CREATE DATABASE IF NOT EXISTS service_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE service_db;

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    available_slots INT NOT NULL
);

INSERT INTO services (service_name, category, fee, available_slots) VALUES
('PHP & PDO Beginner Tutoring Session', 'Programming', 250.00, 10),
('Custom Monochrome Profile Layout Build', 'Web Design', 450.00, 6),
('Cosplay Prop Blueprint & Sizing Check', 'Custom Craft', 320.50, 5),
('SQL Normalization & Query Review', 'Database Help', 280.00, 8);
