<?php
// Model for View/student-overview.php - Student overview numbers (campusradar_abid)
require_once __DIR__ . "/Database.php";

function getSavedStats($userId) {
    return dbRow("SELECT COUNT(*) AS total,
            COUNT(DISTINCT e.category) AS categories,
            SUM(e.start_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AS upcoming,
            SUM(e.registration_deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)) AS closing
        FROM " . DB_ABID . ".saved_events s
        JOIN " . DB_NISHAD . ".events e ON e.id = s.event_id
        WHERE s.user_id = ? AND e.status = 'published'", "i", [$userId]);
}

function getSavedDeadlines($userId) {
    return dbRows("SELECT e.id, e.title, e.registration_deadline
        FROM " . DB_ABID . ".saved_events s
        JOIN " . DB_NISHAD . ".events e ON e.id = s.event_id
        WHERE s.user_id = ? AND e.status = 'published'
          AND e.registration_deadline >= CURDATE()
        ORDER BY e.registration_deadline ASC LIMIT 3", "i", [$userId]);
}
