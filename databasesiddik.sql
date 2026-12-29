-- CampusRadar BD : ADMIN database (platform settings, reports, audit log)
-- Owner: Siddik.   Import this file in phpMyAdmin (Import tab).
CREATE DATABASE IF NOT EXISTS campusradar_siddik
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusradar_siddik;

-- On / off switches of the platform settings page (1 = on, 0 = off).
CREATE TABLE IF NOT EXISTS platform_settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TINYINT(1) NOT NULL DEFAULT 1
);

INSERT IGNORE INTO platform_settings (setting_key, setting_value) VALUES
('registration', 1), ('verification', 1), ('expire', 1),
('reminders', 1), ('review', 1), ('online', 1);

-- Reports sent by students about an event. target_id is campusradar_nishad.events.id.
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    target_type ENUM('event','user','organization') NOT NULL DEFAULT 'event',
    target_id INT NOT NULL,
    target_label VARCHAR(200) NOT NULL,
    reason VARCHAR(100) NOT NULL,
    details VARCHAR(500) NOT NULL DEFAULT '',
    severity ENUM('low','medium','high') NOT NULL DEFAULT 'low',
    status ENUM('open','investigated') NOT NULL DEFAULT 'open',
    reported_by INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Every important administrator action. Rows are only added, never edited.
CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actor VARCHAR(254) NOT NULL,
    action VARCHAR(60) NOT NULL,
    target VARCHAR(200) NOT NULL DEFAULT '',
    result VARCHAR(20) NOT NULL DEFAULT 'Success',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
