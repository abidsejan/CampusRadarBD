<?php
// Model for View/admin-moderation.php - Admin: event moderation queue
require_once __DIR__ . "/Database.php";

function getModerationQueue($search, $status, $sort) {
    $sql = "SELECT e.id, e.title, e.status, e.submitted_at, e.created_at,
            o.name AS org_name, o.university AS org_university, o.verification,
            (SELECT COUNT(*) FROM " . DB_SIDDIK . ".reports r
              WHERE r.target_type = 'event' AND r.target_id = e.id AND r.status = 'open') AS open_reports
        FROM " . DB_NISHAD . ".events e
        JOIN " . DB_NISHAD . ".organizations o ON o.id = e.org_id";
    $types = "";
    $params = [];
    if (in_array($status, ["pending", "flagged", "published"], true)) {
        $sql .= " WHERE e.status = ?";
        $types .= "s";
        $params[] = $status;
    } else {
        $sql .= " WHERE e.status IN ('pending', 'flagged', 'published')";
    }
    if ($search !== "") {
        $sql .= " AND (e.title LIKE ? OR o.name LIKE ? OR o.university LIKE ?)";
        $types .= "sss";
        $like = "%" . $search . "%";
        array_push($params, $like, $like, $like);
    }
    $direction = $sort === "newest" ? "DESC" : "ASC";
    $sql .= " ORDER BY COALESCE(e.submitted_at, e.created_at) " . $direction . " LIMIT 200";
    return dbRows($sql, $types, $params);
}
