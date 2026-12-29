<?php
// Controller for View/student-browse.php.
// Actions: search (AJAX GET -> JSON), toggle_save (AJAX POST -> JSON)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/student-browse.php";
require_once __DIR__ . "/../Model/shared.php";

$action = getAction();

if (isDirectCall(__FILE__) && $action === "search") {
    $me = jsonUser("student");
    $q = textInput($_GET, "q");
    $list = [];
    if ($q !== "" && strlen($q) <= 100) {
        foreach (searchEvents($me["id"], $q, "", "", "", getSetting("expire"), 8) as $event) {
            $list[] = ["id" => $event["id"], "title" => $event["title"],
                       "org" => $event["org_name"],
                       "date" => dateRange($event["start_date"], $event["end_date"])];
        }
    }
    jsonOut($list);
}

if (isDirectCall(__FILE__) && $action === "toggle_save") {
    $me = jsonPost("student");
    $eventId = positiveInt($_POST, "event_id");
    $event = $eventId ? getEvent($eventId) : null;
    if (!$event || $event["status"] !== "published") {
        jsonOut(["error" => "Event not found."], 404);
    }
    $saved = !isEventSaved($me["id"], $eventId);
    if ($saved) { saveEvent($me["id"], $eventId); } else { unsaveEvent($me["id"], $eventId); }
    jsonOut(["saved" => $saved]);
}

$me = requireRole("student");

// ----- data for the view -----
$q = textInput($_GET, "q");
$category = textInput($_GET, "category");
$location = textInput($_GET, "location");
$when = textInput($_GET, "when");
$settings = getSettings();
$locations = eventLocations();
if (!$settings["online"]) {
    $locations = array_values(array_diff($locations, ["Online"]));
}
$events = searchEvents($me["id"], $q, $category, $location, $when, $settings["expire"]);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-browse.php"; }
