<?php
// Controller for View/admin-audit.php (only reads data; other admin controllers add the rows)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$me = requireRole("admin");

$q = textInput($_GET, "q");
$action = textInput($_GET, "action");
$range = textInput($_GET, "range");
$rows = listAudit($q, $action, $range);
$auditActions = getAuditActions();

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-audit.php"; }
