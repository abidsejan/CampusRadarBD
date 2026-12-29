<?php
// Model for View/organizer-create.php - Organizer: create and edit an event (campusradar_nishad)
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/organizer-events.php";

function getOrganizerEvent($userId, $id) {
    return dbRow("SELECT e.* FROM " . DB_NISHAD . ".events e
        WHERE e.id = ? AND " . memberEventsFilter(), "ii", [$id, $userId]);
}

function createEvent($d) {
    $ok = dbRun("INSERT INTO " . DB_NISHAD . ".events
        (org_id, created_by, title, summary, category, audience, description, contact_email,
         start_date, end_date, location, venue, registration_deadline, fee, registration_link,
         segments, status, submitted_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        "iisssssssssssdssss", [$d["org_id"], $d["created_by"], $d["title"], $d["summary"],
        $d["category"], $d["audience"], $d["description"], $d["contact_email"],
        $d["start_date"], $d["end_date"], $d["location"], $d["venue"], $d["deadline"],
        $d["fee"], $d["link"], $d["segments"], $d["status"], $d["submitted_at"]]);
    return $ok ? dbInsertId() : 0;
}

function updateEvent($id, $d) {
    return dbRun("UPDATE " . DB_NISHAD . ".events SET org_id = ?, title = ?, summary = ?,
        category = ?, audience = ?, description = ?, contact_email = ?, start_date = ?,
        end_date = ?, location = ?, venue = ?, registration_deadline = ?, fee = ?,
        registration_link = ?, segments = ?, status = ?,
        submitted_at = COALESCE(?, submitted_at) WHERE id = ?",
        "isssssssssssdssssi", [$d["org_id"], $d["title"], $d["summary"], $d["category"],
        $d["audience"], $d["description"], $d["contact_email"], $d["start_date"],
        $d["end_date"], $d["location"], $d["venue"], $d["deadline"], $d["fee"],
        $d["link"], $d["segments"], $d["status"], $d["submitted_at"], $id]);
}
