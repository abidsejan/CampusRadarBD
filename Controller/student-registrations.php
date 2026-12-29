<?php
// Controller for View/student-registrations.php. Actions: cancel (POST), download (GET -> CSV)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/student-registrations.php";

$me = requireRole("student");
$action = getAction();

if (isDirectCall(__FILE__) && $action === "cancel") {
    postOnly();
    if (cancelRegistration($me["id"], positiveInt($_POST, "id"))) {
        setFlash("Registration cancelled.");
    } else {
        setFlash("This registration cannot be cancelled.", "error");
    }
    header("Location: ../View/student-registrations.php");
    exit;
}

if (isDirectCall(__FILE__) && $action === "download") {
    $out = startCsv("my_registrations.csv");
    fputcsv($out, ["Registration", "Event", "Event date", "Team", "Segment", "Status", "Registered at"]);
    foreach (getAllStudentRegistrations($me["id"]) as $row) {
        $label = registrationLabel($row["status"]);
        fputcsv($out, [registrationCode($row["id"], $row["registered_at"]), csvSafe($row["title"]),
            $row["start_date"], csvSafe($row["team_name"]), csvSafe($row["segment"]),
            $label[0], $row["registered_at"]]);
    }
    fclose($out);
    exit;
}

// ----- data for the view -----
$tab = textInput($_GET, "tab") === "past" ? "past" : "upcoming";
$registrations = getStudentRegistrations($me["id"], $tab);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-registrations.php"; }
