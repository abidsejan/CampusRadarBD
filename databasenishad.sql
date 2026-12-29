-- CampusRadar BD : ORGANIZER database (organizations, members, events)
-- Owner: Nishad.   Import this file in phpMyAdmin (Import tab).
CREATE DATABASE IF NOT EXISTS campusradar_nishad
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusradar_nishad;

-- A club / society / team that publishes events. owner_id is campusradar_nuha.users.id.
CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    university VARCHAR(150) NOT NULL DEFAULT '',
    website VARCHAR(255) NOT NULL DEFAULT '',
    contact_email VARCHAR(254) NOT NULL DEFAULT '',
    social_link VARCHAR(255) NOT NULL DEFAULT '',
    description VARCHAR(500) NOT NULL DEFAULT '',
    verification ENUM('pending','verified','needs_info') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- People who can manage an organization's events (the owner is also listed here).
CREATE TABLE IF NOT EXISTS org_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT NOT NULL,
    user_id INT NOT NULL,
    member_role ENUM('owner','editor') NOT NULL DEFAULT 'editor',
    UNIQUE KEY one_membership (org_id, user_id),
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
);

-- Events. A draft may have empty dates; a submitted event must be complete.
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT NOT NULL,
    created_by INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    summary VARCHAR(255) NOT NULL DEFAULT '',
    category VARCHAR(50) NOT NULL DEFAULT '',
    audience VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT,
    contact_email VARCHAR(254) NOT NULL DEFAULT '',
    start_date DATE NULL,
    end_date DATE NULL,
    location VARCHAR(50) NOT NULL DEFAULT '',
    venue VARCHAR(255) NOT NULL DEFAULT '',
    registration_deadline DATE NULL,
    fee DECIMAL(10,2) NOT NULL DEFAULT 0,
    registration_link VARCHAR(255) NOT NULL DEFAULT '',
    segments VARCHAR(255) NOT NULL DEFAULT '',
    status ENUM('draft','pending','published','flagged','archived') NOT NULL DEFAULT 'draft',
    views INT NOT NULL DEFAULT 0,
    submitted_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
);
