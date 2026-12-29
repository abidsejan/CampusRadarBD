<?php
// Model for View/admin-reports.php - Admin: reports (campusradar_siddik)
require_once __DIR__ . "/Database.php";

function listReports($search, $severity) {
    $sql = "SELECT id, target_label, reason, details, severity, status, created_at
            FROM " . DB_SIDDIK . ".reports WHERE 1 = 1";
    $types = "";
    $params = [];
    if ($search !== "") {
        $sql .= " AND (target_label LIKE ? OR reason LIKE ? OR id = ?)";
        $types .= "ssi";
        $like = "%" . $search . "%";
        $number = (int) preg_replace("/\D/", "", $search);
        array_push($params, $like, $like, $number);
    }
    if (in_array($severity, ["high", "medium", "low"], true)) {
        $sql .= " AND severity = ?";
        $types .= "s";
        $params[] = $severity;
    }
    $sql .= " ORDER BY status = 'open' DESC, id DESC LIMIT 200";
    return dbRows($sql, $types, $params);
}

function getReport($id) {
    return dbRow("SELECT id, target_label, status FROM " . DB_SIDDIK . ".reports WHERE id = ?",
        "i", [$id]);
}

function markReportInvestigated($id) {
    return dbRun("UPDATE " . DB_SIDDIK . ".reports SET status = 'investigated' WHERE id = ?",
        "i", [$id]);
}

function countOpenReports() {
    $row = dbRow("SELECT COUNT(*) AS total FROM " . DB_SIDDIK . ".reports WHERE status = 'open'");
    return (int) $row["total"];
}
