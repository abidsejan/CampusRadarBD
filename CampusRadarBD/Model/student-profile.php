<?php
// Model for View/student-profile.php - Student profile and password (campusradar_abid, campusradar_nuha)
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/shared.php";

function getStudentProfile($userId) {
    createStudentProfile($userId);
    return dbRow("SELECT user_id, department, academic_level, location,
        deadline_reminders, recommended_events, product_updates
        FROM " . DB_ABID . ".student_profiles WHERE user_id = ?", "i", [$userId]);
}

function saveStudentProfile($userId, $department, $level, $location) {
    createStudentProfile($userId);
    return dbRun("UPDATE " . DB_ABID . ".student_profiles
        SET department = ?, academic_level = ?, location = ? WHERE user_id = ?",
        "sssi", [$department, $level, $location, $userId]);
}

function saveStudentPreferences($userId, $deadline, $recommended, $product) {
    createStudentProfile($userId);
    return dbRun("UPDATE " . DB_ABID . ".student_profiles
        SET deadline_reminders = ?, recommended_events = ?, product_updates = ?
        WHERE user_id = ?", "iiii", [$deadline, $recommended, $product, $userId]);
}

function updateUser($id, $name, $email, $university) {
    return dbRun("UPDATE " . DB_NUHA . ".users SET full_name = ?, email = ?, university = ?
        WHERE id = ?", "sssi", [$name, $email, $university, $id]);
}

function getPasswordHash($id) {
    $row = dbRow("SELECT password_hash FROM " . DB_NUHA . ".users WHERE id = ?", "i", [$id]);
    return $row ? $row["password_hash"] : "";
}

function updatePassword($id, $hash) {
    return dbRun("UPDATE " . DB_NUHA . ".users SET password_hash = ? WHERE id = ?",
        "si", [$hash, $id]);
}
