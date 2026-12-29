-- CampusRadar BD : STUDENT database (profile, saved events, registrations)
-- Owner: Abid.   Import this file in phpMyAdmin (Import tab).
CREATE DATABASE IF NOT EXISTS campusradar_abid
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusradar_abid;

-- Extra profile details of a student. user_id is the id in campusradar_nuha.users.
CREATE TABLE IF NOT EXISTS student_profiles (
    user_id INT PRIMARY KEY,
    department VARCHAR(100) NOT NULL DEFAULT '',
    academic_level VARCHAR(50) NOT NULL DEFAULT '',
    location VARCHAR(100) NOT NULL DEFAULT '',
    deadline_reminders TINYINT(1) NOT NULL DEFAULT 1,
    recommended_events TINYINT(1) NOT NULL DEFAULT 1,
    product_updates TINYINT(1) NOT NULL DEFAULT 0
);

-- Bookmarked events. event_id is the id in campusradar_nishad.events.
CREATE TABLE IF NOT EXISTS saved_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    saved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_save_per_event (user_id, event_id)
);

-- A student's registration for an event.
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    team_name VARCHAR(100) NOT NULL DEFAULT '',
    segment VARCHAR(100) NOT NULL DEFAULT '',
    status ENUM('submitted','awaiting_payment','confirmed','needs_review','completed','cancelled')
        NOT NULL DEFAULT 'submitted',
    registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_registration_per_event (user_id, event_id)
);
