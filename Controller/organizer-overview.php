<?php
// Controller for View/organizer-overview.php (only reads data)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/organizer-overview.php";
require_once __DIR__ . "/../Model/organizer-events.php";

$me = requireRole("organizer");

$counts = getEventStatusCounts($me["id"]);
$stats = getOrganizerStats($me["id"]);
$events = array_slice(getOrganizerEvents($me["id"], "", ""), 0, 5);
$percent = $stats["views"] > 0 ? round($stats["registrations"] * 100 / $stats["views"], 1) : 0;

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/organizer-overview.php"; }
