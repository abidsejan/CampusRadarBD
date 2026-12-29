<?php
// Model for View/admin-overview.php - Admin overview numbers
require_once __DIR__ . "/Database.php";

function countUsers() {
    $row = dbRow("SELECT COUNT(*) AS total FROM " . DB_NUHA . ".users WHERE role <> 'admin'");
    return (int) $row["total"];
}

function countEventsByStatus($status) {
    $row = dbRow("SELECT COUNT(*) AS total FROM " . DB_NISHAD . ".events WHERE status = ?",
        "s", [$status]);
    return (int) $row["total"];
}

function getSubmissionsLast7Days() {
    $rows = dbRows("SELECT DATE(submitted_at) AS day, COUNT(*) AS total
        FROM " . DB_NISHAD . ".events
        WHERE submitted_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY DATE(submitted_at)");
    $byDay = [];
    foreach ($rows as $row) { $byDay[$row["day"]] = (int) $row["total"]; }
    $days = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date("Y-m-d", strtotime("-" . $i . " day"));
        $days[] = ["label" => date("D", strtotime($date)), "count" => $byDay[$date] ?? 0];
    }
    return $days;
}

function countSubmissionsPreviousWeek() {
    $row = dbRow("SELECT COUNT(*) AS total FROM " . DB_NISHAD . ".events
        WHERE submitted_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY)
          AND submitted_at < DATE_SUB(CURDATE(), INTERVAL 6 DAY)");
    return (int) $row["total"];
}

function countOrganizationsToVerify() {
    $row = dbRow("SELECT COUNT(*) AS total FROM " . DB_NISHAD . ".organizations
        WHERE verification <> 'verified'");
    return (int) $row["total"];
}
