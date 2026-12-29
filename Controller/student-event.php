<?php
// Controller for View/student-event.php.
// Actions: register, cancel, report (POST forms), toggle_save (AJAX POST -> JSON)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/shared.php";
require_once __DIR__ . "/../Model/student-browse.php";
require_once __DIR__ . "/../Model/student-registrations.php";

$action = getAction();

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

if (isDirectCall(__FILE__) && in_array($action, ["register", "cancel", "report"], true)) {
    postOnly();
    $eventId = positiveInt($_POST, "event_id");
    $event = $eventId ? getEvent($eventId) : null;
    if (!$event) { http_response_code(404); die("Event not found."); }
    $segments = array_filter(array_map("trim", explode(",", $event["segments"])));
    $error = "";

    if ($action === "register") {
        $team = textInput($_POST, "team");
        $segment = textInput($_POST, "segment");
        if ($event["status"] !== "published" || !isRegistrationOpen($event)) {
            $error = "Registration for this event is closed.";
        } elseif (mb_strlen($team) > 100) {
            $error = "Team name can have at most 100 characters.";
        } elseif ($segments && !in_array($segment, $segments, true)) {
            $error = "Choose one of the event segments.";
        } else {
            $status = (float) $event["fee"] > 0 ? "awaiting_payment" : "submitted";
            if (registerForEvent($me["id"], $eventId, $team, $segments ? $segment : "", $status)) {
                setFlash("You are registered. Track it in My registrations.");
            } else {
                $error = "You already have a registration for this event.";
            }
        }
    } elseif ($action === "cancel") {
        if (cancelRegistration($me["id"], positiveInt($_POST, "id"))) {
            setFlash("Registration cancelled.");
        } else {
            $error = "This registration cannot be cancelled.";
        }
    } else { // report
        $reason = textInput($_POST, "reason");
        $details = textInput($_POST, "details");
        if (!array_key_exists($reason, reportReasons()) || mb_strlen($details) > 500) {
            $error = "Choose a reason and keep the details under 500 characters.";
        } elseif (createReport($eventId, $event["title"], $reason, $details, $me["id"])) {
            setFlash("Thank you. The moderators will look at your report.");
        } else {
            $error = "Could not send the report. Try again.";
        }
    }
    if ($error !== "") { setFlash($error, "error"); }
    header("Location: ../View/student-event.php?id=" . $eventId);
    exit;
}

// ----- data for the view -----
$id = positiveInt($_GET, "id");
$event = $id ? getEvent($id) : null;
if (!$event || $event["status"] !== "published") {
    http_response_code(404);
    die("Event not found.");
}
addEventView($id);
$saved = isEventSaved($me["id"], $id);
$registration = getRegistration($me["id"], $id);
$active_registration = $registration && $registration["status"] !== "cancelled";
$open = isRegistrationOpen($event);
$badge = eventOpenBadge($event);
$segments = array_filter(array_map("trim", explode(",", $event["segments"])));

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-event.php"; }
