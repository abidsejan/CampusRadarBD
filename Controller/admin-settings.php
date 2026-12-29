<?php
// Controller for View/admin-settings.php. Action: save (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-settings.php";
require_once __DIR__ . "/../Model/shared.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$me = requireRole("admin");

if (isDirectCall(__FILE__) && getAction() === "save") {
    postOnly();
    // An unchecked check box is not sent by the browser, so "isset" means ON.
    $on = 0;
    foreach (settingNames() as $name) {
        $value = isset($_POST[$name]);
        saveSetting($name, $value);
        if ($value) { $on++; }
    }
    addAudit($me["email"], "Settings updated", $on . " of " . count(settingNames()) . " options on");
    setFlash("Settings saved. " . $on . " of " . count(settingNames()) . " options are on.");
    header("Location: ../View/admin-settings.php");
    exit;
}

// ----- data for the view -----
$settings = getSettings();
$items = [
    "registration" => ["Allow new user registration", "Users can create student accounts"],
    "verification" => ["Require organizer verification", "Unverified organizers cannot publish events"],
    "expire" => ["Automatically expire past events", "Hide events after the end date"],
    "reminders" => ["Email deadline reminders", "Send scheduled reminders to opted-in users"],
    "review" => ["Require admin review", "Newly submitted events need approval"],
    "online" => ["Allow online event listings", "Enable online and hybrid events"]
];

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-settings.php"; }
