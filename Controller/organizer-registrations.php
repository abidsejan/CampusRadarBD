<?php
// Controller for View/organizer-registrations.php.
// Actions: set_status (AJAX POST -> JSON), export (GET -> CSV)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/organizer-registrations.php";

$action = getAction();

if (isDirectCall(__FILE__) && $action === "set_status") {
    $me = jsonPost("organizer");
    $id = positiveInt($_POST, "id");
    $status = textInput($_POST, "status");
    $all = registrationStatuses();
    if (!$id || !isset($all[$status])) { jsonOut(["error" => "Invalid status."], 400); }
    if (!getRegistrationForOrganizer($id, $me["id"])) { jsonOut(["error" => "Registration not found."], 404); }
    if (!setRegistrationStatus($id, $status)) { jsonOut(["error" => "Could not save."], 500); }
    jsonOut(["label" => $all[$status][0], "color" => $all[$status][1]]);
}

$me = requireRole("organizer");
$eventId = positiveInt($_GET, "event");
$q = textInput($_GET, "q");

if (isDirectCall(__FILE__) && $action === "export") {
    $out = startCsv("registrations.csv");
    fputcsv($out, ["Registration", "Event", "Name", "Email", "University", "Team", "Segment", "Status", "Registered at"]);
    foreach (getOrganizerRegistrations($me["id"], $eventId, $q) as $row) {
        $label = registrationLabel($row["status"]);
        fputcsv($out, [registrationCode($row["id"], $row["registered_at"]), csvSafe($row["title"]),
            csvSafe($row["full_name"]), csvSafe($row["email"]), csvSafe($row["university"]),
            csvSafe($row["team_name"]), csvSafe($row["segment"]), $label[0], $row["registered_at"]]);
    }
    fclose($out);
    exit;
}

// ----- data for the view -----
$myEvents = getOrganizerEventList($me["id"]);
$registrations = getOrganizerRegistrations($me["id"], $eventId, $q);
$exportUrl = "../Controller/organizer-registrations.php?action=export&event=" . $eventId . "&q=" . urlencode($q);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/organizer-registrations.php"; }
