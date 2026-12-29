-- CampusRadar BD : AUTHENTICATION database (sign in, sign up, forgot / reset password)
-- Owner: Nuha.   Import this file in phpMyAdmin (Import tab).
CREATE DATABASE IF NOT EXISTS campusradar_nuha
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusradar_nuha;

-- One table for every account. The role decides which workspace opens after login.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','organizer','admin') NOT NULL,
    university VARCHAR(150) NOT NULL DEFAULT '',
    status ENUM('active','suspended') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Reset links. Only a SHA-256 hash of the token is stored.
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Real universities of Bangladesh, used as suggestions on the sign-up form.
CREATE TABLE IF NOT EXISTS universities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE
);

INSERT IGNORE INTO universities (name) VALUES
('American International University-Bangladesh (AIUB)'),
('Bangladesh University of Engineering and Technology (BUET)'),
('Bangladesh University of Professionals (BUP)'),
('BRAC University'),
('Chittagong University of Engineering and Technology (CUET)'),
('Daffodil International University'),
('Dhaka University of Engineering and Technology (DUET)'),
('East West University'),
('Independent University, Bangladesh (IUB)'),
('Islamic University of Technology (IUT)'),
('Jagannath University'),
('Jahangirnagar University'),
('Khulna University'),
('Khulna University of Engineering and Technology (KUET)'),
('Military Institute of Science and Technology (MIST)'),
('National University Bangladesh'),
('North South University'),
('Rajshahi University of Engineering and Technology (RUET)'),
('Shahjalal University of Science and Technology (SUST)'),
('Ahsanullah University of Science and Technology (AUST)'),
('United International University (UIU)'),
('University of Chittagong'),
('University of Dhaka'),
('University of Rajshahi');

-- The first administrator account (needed to open the admin workspace).
-- Email: admin@campusradar.bd    Password: Admin@12345   -> change it after the first login.
INSERT IGNORE INTO users (full_name, email, password_hash, role, university)
VALUES ('Platform Administrator', 'admin@campusradar.bd',
        '$2y$10$eXebrFPKP6EJoWgFgt3dTuRJyZPfxZ2biUGQb9/8ZdwUF2mY6vFMW', 'admin', 'CampusRadar BD');
