<?php
// Model for View/student-browse.php - Browse events + the star button (campusradar_nishad, campusradar_abid)
require_once __DIR__ . "/Database.php";

function searchEvents($userId, $q, $category, $location, $when, $hidePast, $limit = 60) {
    $sql = "SELECT e.id, e.title, e.category, e.start_date, e.end_date, e.location,
            e.registration_deadline, e.status, o.name AS org_name, o.university AS org_university,
            (SELECT COUNT(*) FROM " . DB_ABID . ".saved_events s
              WHERE s.event_id = e.id AND s.user_id = ?) AS is_saved
        FROM " . DB_NISHAD . ".events e
        JOIN " . DB_NISHAD . ".organizations o ON o.id = e.org_id
        WHERE e.status = 'published'";
    $types = "i";
    $params = [$userId];
    if ($hidePast) {
        $sql .= " AND e.end_date >= CURDATE()";
    }
    if ($q !== "") {
        $sql .= " AND (e.title LIKE ? OR e.summary LIKE ? OR e.description LIKE ?
                  OR e.audience LIKE ? OR e.category LIKE ? OR o.name LIKE ? OR o.university LIKE ?)";
        $types .= "sssssss";
        $like = "%" . $q . "%";
        array_push($params, $like, $like, $like, $like, $like, $like, $like);
    }
    if ($category !== "") {
        $sql .= " AND e.category = ?";
        $types .= "s";
        $params[] = $category;
    }
    if ($location !== "") {
        $sql .= " AND e.location = ?";
        $types .= "s";
        $params[] = $location;
    }
    if ($when === "week") {
        $sql .= " AND e.start_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND e.end_date >= CURDATE()";
    } elseif ($when === "month") {
        $sql .= " AND e.start_date <= LAST_DAY(CURDATE()) AND e.end_date >= CURDATE()";
    }
    $sql .= " ORDER BY e.start_date ASC LIMIT " . (int) $limit;
    return dbRows($sql, $types, $params);
}

// ---------- Organizers ----------

function isEventSaved($userId, $eventId) {
    $row = dbRow("SELECT id FROM " . DB_ABID . ".saved_events WHERE user_id = ? AND event_id = ?",
        "ii", [$userId, $eventId]);
    return $row !== null;
}

function saveEvent($userId, $eventId) {
    return dbRun("INSERT IGNORE INTO " . DB_ABID . ".saved_events (user_id, event_id)
        VALUES (?, ?)", "ii", [$userId, $eventId]);
}

function unsaveEvent($userId, $eventId) {
    return dbRun("DELETE FROM " . DB_ABID . ".saved_events WHERE user_id = ? AND event_id = ?",
        "ii", [$userId, $eventId]);
}
