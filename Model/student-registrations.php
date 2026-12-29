<?php
// Model for View/student-registrations.php - My registrations (campusradar_abid)
require_once __DIR__ . "/Database.php";

function getStudentRegistrations($userId, $tab) {
    $past = "(r.status IN ('completed', 'cancelled') OR e.end_date < CURDATE())";
    $where = $tab === "past" ? $past : "NOT " . $past;
    return dbRows("SELECT r.id, r.team_name, r.segment, r.status, r.registered_at,
            e.id AS event_id, e.title, e.start_date, e.end_date
        FROM " . DB_ABID . ".registrations r
        JOIN " . DB_NISHAD . ".events e ON e.id = r.event_id
        WHERE r.user_id = ? AND " . $where . "
        ORDER BY e.start_date ASC", "i", [$userId]);
}

function getAllStudentRegistrations($userId) {
    return dbRows("SELECT r.id, r.team_name, r.segment, r.status, r.registered_at,
            e.title, e.start_date
        FROM " . DB_ABID . ".registrations r
        JOIN " . DB_NISHAD . ".events e ON e.id = r.event_id
        WHERE r.user_id = ? ORDER BY r.registered_at DESC", "i", [$userId]);
}

function cancelRegistration($userId, $registrationId) {
    return dbRun("UPDATE " . DB_ABID . ".registrations SET status = 'cancelled'
        WHERE id = ? AND user_id = ? AND status NOT IN ('completed', 'cancelled')",
        "ii", [$registrationId, $userId]);
}
