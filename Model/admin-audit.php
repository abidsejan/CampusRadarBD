<?php
// Model for View/admin-audit.php - Admin: audit log (campusradar_siddik)
require_once __DIR__ . "/Database.php";

function addAudit($actor, $action, $target, $result = "Success") {
    return dbRun("INSERT INTO " . DB_SIDDIK . ".audit_log (actor, action, target, result)
        VALUES (?, ?, ?, ?)", "ssss", [$actor, $action, $target, $result]);
}

function getAuditActions() {
    return dbRows("SELECT DISTINCT action FROM " . DB_SIDDIK . ".audit_log ORDER BY action");
}

function listAudit($search, $action, $range) {
    $sql = "SELECT actor, action, target, result, created_at FROM " . DB_SIDDIK . ".audit_log
            WHERE 1 = 1";
    $types = "";
    $params = [];
    if ($range === "today") {
        $sql .= " AND created_at >= CURDATE()";
    } elseif ($range === "7") {
        $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    } else {
        $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
    }
    if ($search !== "") {
        $sql .= " AND (actor LIKE ? OR action LIKE ? OR target LIKE ?)";
        $types .= "sss";
        $like = "%" . $search . "%";
        array_push($params, $like, $like, $like);
    }
    if ($action !== "") {
        $sql .= " AND action = ?";
        $types .= "s";
        $params[] = $action;
    }
    $sql .= " ORDER BY id DESC LIMIT 200";
    return dbRows($sql, $types, $params);
}
