<?php
// Model for View/organizer-overview.php - Organizer overview numbers
require_once __DIR__ . "/Database.php";

function getOrganizerStats($userId) {
    $events = dbRow("SELECT COALESCE(SUM(e.views), 0) AS views FROM " . DB_NISHAD . ".events e
        WHERE " . memberEventsFilter(), "i", [$userId]);
    $regs = dbRow("SELECT COUNT(*) AS total FROM " . DB_ABID . ".registrations r
        JOIN " . DB_NISHAD . ".events e ON e.id = r.event_id
        WHERE r.status <> 'cancelled' AND " . memberEventsFilter(), "i", [$userId]);
    return ["views" => (int) $events["views"], "registrations" => (int) $regs["total"]];
}
