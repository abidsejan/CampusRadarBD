<?php
// Model for View/organizer-registrations.php - Organizer: registrations of the organization's events
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/organizer-events.php";

function getOrganizerEventList($userId) {
    return dbRows("SELECT e.id, e.title FROM " . DB_NISHAD . ".events e
        WHERE " . memberEventsFilter() . " ORDER BY e.title", "i", [$userId]);
}

function getOrganizerRegistrations($organizerId, $eventId, $search) {
    $sql = "SELECT r.id, r.team_name, r.segment, r.status, r.registered_at,
            u.full_name, u.email, u.university, e.title
        FROM " . DB_ABID . ".registrations r
        JOIN " . DB_NISHAD . ".events e ON e.id = r.event_id
        JOIN " . DB_NUHA . ".users u ON u.id = r.user_id
        WHERE e.org_id IN (SELECT org_id FROM " . DB_NISHAD . ".org_members WHERE user_id = ?)";
    $types = "i";
    $params = [$organizerId];
    if ($eventId > 0) {
        $sql .= " AND e.id = ?";
        $types .= "i";
        $params[] = $eventId;
    }
    if ($search !== "") {
        $sql .= " AND (u.full_name LIKE ? OR r.team_name LIKE ? OR u.email LIKE ? OR r.id = ?)";
        $types .= "sssi";
        $like = "%" . $search . "%";
        $number = (int) preg_replace("/\D/", "", $search);
        array_push($params, $like, $like, $like, $number);
    }
    $sql .= " ORDER BY r.id DESC LIMIT 300";
    return dbRows($sql, $types, $params);
}

function getRegistrationForOrganizer($registrationId, $organizerId) {
    return dbRow("SELECT r.id, r.status FROM " . DB_ABID . ".registrations r
        JOIN " . DB_NISHAD . ".events e ON e.id = r.event_id
        WHERE r.id = ?
          AND e.org_id IN (SELECT org_id FROM " . DB_NISHAD . ".org_members WHERE user_id = ?)",
        "ii", [$registrationId, $organizerId]);
}

function setRegistrationStatus($registrationId, $status) {
    return dbRun("UPDATE " . DB_ABID . ".registrations SET status = ? WHERE id = ?",
        "si", [$status, $registrationId]);
}
