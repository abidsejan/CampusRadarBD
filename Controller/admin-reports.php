<?php
// Controller for View/admin-reports.php. Action: investigate (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-reports.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$me = requireRole("admin");

if (isDirectCall(__FILE__) && getAction() === "investigate") {
    postOnly();
    $id = positiveInt($_POST, "id");
    $report = $id ? getReport($id) : null;
    if (!$report) {
        setFlash("Report not found.", "error");
    } elseif (markReportInvestigated($id)) {
        addAudit($me["email"], "Report investigated", reportCode($id) . " - " . $report["target_label"]);
        setFlash(reportCode($id) . " is marked as investigated.");
    } else {
        setFlash("Could not save.", "error");
    }
    header("Location: ../View/admin-reports.php");
    exit;
}

// ----- data for the view -----
$q = textInput($_GET, "q");
$severity = textInput($_GET, "severity");
$reports = listReports($q, $severity);
$colors = ["high" => "red", "medium" => "yellow", "low" => "green"];

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-reports.php"; }
