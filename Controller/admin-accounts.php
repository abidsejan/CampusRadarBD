<?php
// Controller for View/admin-accounts.php.
// Actions: set_status (AJAX POST -> JSON), export (GET -> CSV)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-accounts.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$action = getAction();

if (isDirectCall(__FILE__) && $action === "set_status") {
    $me = jsonPost("admin");
    $id = positiveInt($_POST, "id");
    $status = textInput($_POST, "status") === "suspended" ? "suspended" : "active";
    $user = $id ? getUser($id) : null;
    if (!$user || $user["role"] === "admin") { jsonOut(["error" => "Account not found."], 404); }
    if (!setUserStatus($id, $status)) { jsonOut(["error" => "Could not save."], 500); }
    addAudit($me["email"], $status === "suspended" ? "Account suspended" : "Account activated", $user["email"]);
    jsonOut(["status" => $status]);
}

$me = requireRole("admin");
$q = textInput($_GET, "q");
$role = textInput($_GET, "role");
$status = textInput($_GET, "status");
$users = listUsers($q, $role, $status);

if (isDirectCall(__FILE__) && $action === "export") {
    $out = startCsv("accounts.csv");
    fputcsv($out, ["ID", "Name", "Email", "Role", "University", "Status", "Joined"]);
    foreach ($users as $user) {
        fputcsv($out, [$user["id"], csvSafe($user["full_name"]), csvSafe($user["email"]), $user["role"],
            csvSafe($user["university"]), $user["status"], $user["created_at"]]);
    }
    fclose($out);
    addAudit($me["email"], "Accounts exported", count($users) . " accounts");
    exit;
}

// ----- data for the view -----
$exportUrl = "../Controller/admin-accounts.php?action=export&q=" . urlencode($q) . "&role=" . urlencode($role) . "&status=" . urlencode($status);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-accounts.php"; }
