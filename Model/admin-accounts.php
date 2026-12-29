<?php
// Model for View/admin-accounts.php - Admin: accounts (campusradar_nuha)
require_once __DIR__ . "/Database.php";

function listUsers($search, $role, $status) {
    $sql = "SELECT id, full_name, email, role, university, status, created_at
            FROM " . DB_NUHA . ".users WHERE 1 = 1";
    $types = "";
    $params = [];
    if ($search !== "") {
        $sql .= " AND (full_name LIKE ? OR email LIKE ? OR id = ?)";
        $types .= "ssi";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
        $params[] = (int) $search;
    }
    if (in_array($role, ["student", "organizer", "admin"], true)) {
        $sql .= " AND role = ?";
        $types .= "s";
        $params[] = $role;
    }
    if (in_array($status, ["active", "suspended"], true)) {
        $sql .= " AND status = ?";
        $types .= "s";
        $params[] = $status;
    }
    $sql .= " ORDER BY id DESC LIMIT 200";
    return dbRows($sql, $types, $params);
}

function setUserStatus($id, $status) {
    return dbRun("UPDATE " . DB_NUHA . ".users SET status = ? WHERE id = ? AND role <> 'admin'",
        "si", [$status, $id]);
}
