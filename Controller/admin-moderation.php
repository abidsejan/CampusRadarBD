<?php
// Controller for View/admin-moderation.php. Action: review (POST) - approve or flag an event
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-moderation.php";
require_once __DIR__ . "/../Model/shared.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$me = requireRole("admin");

if (isDirectCall(__FILE__) && getAction() === "review") {
    postOnly();
    $id = positiveInt($_POST, "id");
    $to = textInput($_POST, "to");
    $event = $id ? getEvent($id) : null;
    if (!$event || !in_array($to, ["published", "flagged"], true) ||
        !in_array($event["status"], ["pending", "published", "flagged"], true)) {
        setFlash("Event not found.", "error");
    } elseif (setEventStatus($id, $to)) {
        addAudit($me["email"], $to === "published" ? "Event approved" : "Event flagged", $event["title"]);
        setFlash($to === "published" ? "Event approved and published." : "Event flagged and hidden from students.");
    } else {
        setFlash("Could not save.", "error");
    }
    header("Location: ../View/admin-moderation.php");
    exit;
}

// ----- data for the view -----
$q = textInput($_GET, "q");
$status = textInput($_GET, "status");
if ($status === "") { $status = "pending"; }   // the queue starts with events waiting for review
$sort = textInput($_GET, "sort") === "newest" ? "newest" : "oldest";
$events = getModerationQueue($q, $status, $sort);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-moderation.php"; }
