<?php
// Model for View/admin-organizations.php - Admin: organization verification (campusradar_nishad)
require_once __DIR__ . "/Database.php";

function listOrganizations($search, $verification) {
    $sql = "SELECT id, name, university, verification FROM " . DB_NISHAD . ".organizations
            WHERE 1 = 1";
    $types = "";
    $params = [];
    if ($search !== "") {
        $sql .= " AND (name LIKE ? OR university LIKE ?)";
        $types .= "ss";
        $like = "%" . $search . "%";
        array_push($params, $like, $like);
    }
    if (in_array($verification, ["verified", "pending", "needs_info"], true)) {
        $sql .= " AND verification = ?";
        $types .= "s";
        $params[] = $verification;
    }
    $sql .= " ORDER BY id DESC LIMIT 200";
    return dbRows($sql, $types, $params);
}

function getOrganization($id) {
    return dbRow("SELECT id, name, verification FROM " . DB_NISHAD . ".organizations
        WHERE id = ?", "i", [$id]);
}

function setVerification($id, $status) {
    return dbRun("UPDATE " . DB_NISHAD . ".organizations SET verification = ? WHERE id = ?",
        "si", [$status, $id]);
}
