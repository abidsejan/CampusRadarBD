<?php
// Controller for View/admin-overview.php (only reads data)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-overview.php";
require_once __DIR__ . "/../Model/admin-reports.php";

$me = requireRole("admin");

$days = getSubmissionsLast7Days();
$thisWeek = array_sum(array_column($days, "count"));
$lastWeek = countSubmissionsPreviousWeek();
$max = max(1, max(array_column($days, "count")));
if ($lastWeek > 0) {
    $change = round(($thisWeek - $lastWeek) * 100 / $lastWeek);
    $changeText = "Submissions are " . ($change >= 0 ? "up " : "down ") . abs($change) . "% compared with the week before.";
} else {
    $changeText = $thisWeek . " submissions in the last 7 days.";
}
$pending = countEventsByStatus("pending");
$openReports = countOpenReports();

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-overview.php"; }
