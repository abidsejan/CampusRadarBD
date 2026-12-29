<?php
// Model for View/student-event.php - Event details, registration and reports
require_once __DIR__ . "/Database.php";


function addEventView($id) {
    return dbRun("UPDATE " . DB_NISHAD . ".events SET views = views + 1 WHERE id = ?", "i", [$id]);
}

function getRegistration($userId, $eventId) {
    return dbRow("SELECT id, team_name, segment, status, registered_at
        FROM " . DB_ABID . ".registrations WHERE user_id = ? AND event_id = ?",
        "ii", [$userId, $eventId]);
}

function registerForEvent($userId, $eventId, $team, $segment, $status) {
    $old = getRegistration($userId, $eventId);
    if ($old && $old["status"] !== "cancelled") { return false; }
    if ($old) {
        return dbRun("UPDATE " . DB_ABID . ".registrations
            SET team_name = ?, segment = ?, status = ?, registered_at = NOW()
            WHERE id = ?", "sssi", [$team, $segment, $status, $old["id"]]);
    }
    return dbRun("INSERT INTO " . DB_ABID . ".registrations
        (user_id, event_id, team_name, segment, status) VALUES (?, ?, ?, ?, ?)",
        "iisss", [$userId, $eventId, $team, $segment, $status]);
}

function createReport($eventId, $label, $reason, $details, $userId) {
    $reasons = reportReasons();
    $severity = $reasons[$reason] ?? "low";
    return dbRun("INSERT INTO " . DB_SIDDIK . ".reports
        (target_type, target_id, target_label, reason, details, severity, reported_by)
        VALUES ('event', ?, ?, ?, ?, ?, ?)",
        "issssi", [$eventId, $label, $reason, $details, $severity, $userId]);
}
