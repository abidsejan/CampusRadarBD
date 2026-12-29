<?php
// Model for View/student-saved.php - Saved events (campusradar_abid)
require_once __DIR__ . "/Database.php";

function getSavedEvents($userId, $sort) {
    $order = $sort === "newest" ? "s.saved_at DESC" : "e.start_date ASC";
    return dbRows("SELECT e.id, e.title, e.category, e.start_date, e.end_date, e.location,
            e.registration_deadline, e.status, o.name AS org_name, o.university AS org_university,
            s.saved_at
        FROM " . DB_ABID . ".saved_events s
        JOIN " . DB_NISHAD . ".events e ON e.id = s.event_id
        JOIN " . DB_NISHAD . ".organizations o ON o.id = e.org_id
        WHERE s.user_id = ? AND e.status = 'published'
        ORDER BY " . $order, "i", [$userId]);
}
