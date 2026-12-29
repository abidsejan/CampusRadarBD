<?php
// Controller for View/organizer-events.php. Actions: archive, restore, delete (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/organizer-events.php";
require_once __DIR__ . "/../Model/shared.php";
require_once __DIR__ . "/../Model/organizer-create.php";

$me = requireRole("organizer");
$action = getAction();

if (isDirectCall(__FILE__) && in_array($action, ["archive", "restore", "delete"], true)) {
    postOnly();
    $id = positiveInt($_POST, "id");
    $ok = false;
    if ($id && getOrganizerEvent($me["id"], $id)) {
        if ($action === "delete") { $ok = deleteEvent($id); }
        else { $ok = setEventStatus($id, $action === "archive" ? "archived" : "draft"); }
    }
    if ($ok) {
        setFlash(["archive" => "Event archived.", "restore" => "Event restored as a draft.",
                  "delete" => "Event deleted."][$action]);
    } else {
        setFlash("Could not change the event.", "error");
    }
    header("Location: ../View/organizer-events.php");
    exit;
}

// ----- data for the view -----
$q = textInput($_GET, "q");
$status = textInput($_GET, "status");
$counts = getEventStatusCounts($me["id"]);
$events = getOrganizerEvents($me["id"], $q, $status);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/organizer-events.php"; }
