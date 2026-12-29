<?php
// Shared Model: small queries that pages of several people need.
// (settings, one event, event status, e-mail check, student profile row)
require_once __DIR__ . "/Database.php";

function getSettings() {
    $settings = [];
    foreach (settingNames() as $name) { $settings[$name] = true; }
    $rows = dbRows("SELECT setting_key, setting_value FROM " . DB_SIDDIK . ".platform_settings");
    foreach ($rows as $row) {
        $settings[$row["setting_key"]] = (bool) $row["setting_value"];
    }
    return $settings;
}

function getSetting($name) {
    $settings = getSettings();
    return $settings[$name] ?? true;
}

function getEvent($id) {
    return dbRow("SELECT e.*, o.name AS org_name, o.university AS org_university,
            o.verification AS org_verification
        FROM " . DB_NISHAD . ".events e
        JOIN " . DB_NISHAD . ".organizations o ON o.id = e.org_id
        WHERE e.id = ?", "i", [$id]);
}

function setEventStatus($id, $status) {
    return dbRun("UPDATE " . DB_NISHAD . ".events SET status = ? WHERE id = ?", "si", [$status, $id]);
}

function emailExists($email, $exceptId = 0) {
    $row = dbRow("SELECT id FROM " . DB_NUHA . ".users WHERE email = ? AND id <> ?",
        "si", [$email, $exceptId]);
    return $row !== null;
}

function createStudentProfile($userId) {
    return dbRun("INSERT IGNORE INTO " . DB_ABID . ".student_profiles (user_id) VALUES (?)",
        "i", [$userId]);
}
