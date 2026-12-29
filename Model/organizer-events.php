<?php
// Model for View/organizer-events.php - Organizer: list, archive and delete events (campusradar_nishad)
require_once __DIR__ . "/Database.php";

function memberEventsFilter() {
    return "e.org_id IN (SELECT org_id FROM " . DB_NISHAD . ".org_members WHERE user_id = ?)";
}

function getOrganizerEvents($userId, $search, $status) {
    $sql = "SELECT e.id, e.title, e.status, e.registration_deadline, e.views, e.updated_at,
            o.name AS org_name, o.university AS org_university
        FROM " . DB_NISHAD . ".events e
        JOIN " . DB_NISHAD . ".organizations o ON o.id = e.org_id
        WHERE " . memberEventsFilter();
    $types = "i";
    $params = [$userId];
    if ($search !== "") {
        $sql .= " AND (e.title LIKE ? OR e.status LIKE ?)";
        $types .= "ss";
        $like = "%" . $search . "%";
        array_push($params, $like, $like);
    }
    if (in_array($status, ["draft", "pending", "published", "flagged", "archived"], true)) {
        $sql .= " AND e.status = ?";
        $types .= "s";
        $params[] = $status;
    }
    $sql .= " ORDER BY e.updated_at DESC LIMIT 200";
    return dbRows($sql, $types, $params);
}

function getEventStatusCounts($userId) {
    $counts = ["all" => 0, "draft" => 0, "pending" => 0, "published" => 0,
               "flagged" => 0, "archived" => 0];
    $rows = dbRows("SELECT e.status, COUNT(*) AS total FROM " . DB_NISHAD . ".events e
        WHERE " . memberEventsFilter() . " GROUP BY e.status", "i", [$userId]);
    foreach ($rows as $row) {
        $counts[$row["status"]] = (int) $row["total"];
        $counts["all"] += (int) $row["total"];
    }
    return $counts;
}


function deleteEvent($id) {
    // Remove the records that point to this event in the other databases first.
    dbRun("DELETE FROM " . DB_ABID . ".saved_events WHERE event_id = ?", "i", [$id]);
    dbRun("DELETE FROM " . DB_ABID . ".registrations WHERE event_id = ?", "i", [$id]);
    dbRun("DELETE FROM " . DB_SIDDIK . ".reports WHERE target_type = 'event' AND target_id = ?", "i", [$id]);
    return dbRun("DELETE FROM " . DB_NISHAD . ".events WHERE id = ?", "i", [$id]);
}

// ---------- Admin ----------
