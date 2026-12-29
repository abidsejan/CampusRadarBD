<?php
// Controller for View/student-overview.php (only reads data)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/student-overview.php";
require_once __DIR__ . "/../Model/student-saved.php";

$me = requireRole("student");

$stats = getSavedStats($me["id"]);
$savedEvents = array_slice(getSavedEvents($me["id"], "upcoming"), 0, 3);
$deadlines = getSavedDeadlines($me["id"]);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-overview.php"; }
