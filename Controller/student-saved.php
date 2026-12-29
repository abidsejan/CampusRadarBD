<?php
// Controller for View/student-saved.php. Action: remove (AJAX POST -> JSON)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/student-saved.php";
require_once __DIR__ . "/../Model/student-browse.php";

if (isDirectCall(__FILE__) && getAction() === "remove") {
    $me = jsonPost("student");
    $eventId = positiveInt($_POST, "event_id");
    if (!$eventId) { jsonOut(["error" => "Event not found."], 404); }
    unsaveEvent($me["id"], $eventId);
    jsonOut(["saved" => false]);
}

$me = requireRole("student");

// ----- data for the view -----
$sort = textInput($_GET, "sort") === "newest" ? "newest" : "upcoming";
$events = getSavedEvents($me["id"], $sort);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-saved.php"; }
