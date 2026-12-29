<?php
// Controller for View/organizer-create.php (create and edit). Action: save (POST)
// "intent" is "draft" (Save draft) or "submit".
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/organizer-create.php";
require_once __DIR__ . "/../Model/organizer-settings.php";
require_once __DIR__ . "/../Model/shared.php";

$me = requireRole("organizer");
$errors = [];
$settings = getSettings();
$editId = positiveInt($_POST, "id") ?: positiveInt($_GET, "id");

function validDate($text) {
    $date = DateTime::createFromFormat("Y-m-d", $text);
    return $date && $date->format("Y-m-d") === $text;
}

$event = null;
if ($editId) {
    $event = getOrganizerEvent($me["id"], $editId);
    if (!$event) { http_response_code(404); die("Event not found."); }
}

if (isDirectCall(__FILE__) && getAction() === "save") {
    postOnly();
    $intent = textInput($_POST, "intent") === "draft" ? "draft" : "submit";
    if ($event && $intent === "draft" && $event["status"] !== "draft") { $intent = "submit"; }
    $form = [
        "title" => textInput($_POST, "title"), "summary" => textInput($_POST, "summary"),
        "org_id" => positiveInt($_POST, "org_id"), "category" => textInput($_POST, "category"),
        "audience" => textInput($_POST, "audience"), "description" => textInput($_POST, "description"),
        "contact" => textInput($_POST, "contact"), "start_date" => textInput($_POST, "start_date"),
        "end_date" => textInput($_POST, "end_date"), "location" => textInput($_POST, "location"),
        "venue" => textInput($_POST, "venue"), "deadline" => textInput($_POST, "deadline"),
        "fee" => textInput($_POST, "fee"), "link" => textInput($_POST, "link"),
        "segments" => textInput($_POST, "segments")
    ];

    // The host organization must be one of this organizer's organizations.
    $host = null;
    foreach (getUserOrganizations($me["id"]) as $org) {
        if ((int) $org["id"] === $form["org_id"]) { $host = $org; }
    }

    // Rules for every save (draft or submit)
    $minTitle = $intent === "draft" ? 3 : 5;
    if (mb_strlen($form["title"]) < $minTitle || mb_strlen($form["title"]) > 150) {
        $errors["title"] = "Event title needs " . $minTitle . " to 150 characters.";
    }
    if (!$host) { $errors["org_id"] = "Select your organization."; }
    if ($form["category"] !== "" && !in_array($form["category"], eventCategories(), true)) {
        $errors["category"] = "Choose a category from the list.";
    }
    if ($form["contact"] !== "" && (strlen($form["contact"]) > 254 || !filter_var($form["contact"], FILTER_VALIDATE_EMAIL))) {
        $errors["contact"] = "Enter a valid contact email.";
    }
    if ($form["location"] !== "" && !in_array($form["location"], eventLocations(), true)) {
        $errors["location"] = "Choose a location from the list.";
    }
    if ($form["location"] === "Online" && !$settings["online"]) {
        $errors["location"] = "Online events are switched off by the administrator.";
    }
    foreach (["start_date", "end_date", "deadline"] as $key) {
        if ($form[$key] !== "" && !validDate($form[$key])) { $errors[$key] = "Enter a valid date."; }
    }
    if ($form["fee"] === "") { $form["fee"] = "0"; }
    if (!is_numeric($form["fee"]) || $form["fee"] < 0 || $form["fee"] > 99999999) {
        $errors["fee"] = "Enter the fee as a number (0 for free).";
    }
    if ($form["link"] !== "" && !validUrl($form["link"])) {
        $errors["link"] = "Enter a full link starting with http:// or https://";
    }
    if (mb_strlen($form["summary"]) > 255 || mb_strlen($form["audience"]) > 255 ||
        mb_strlen($form["venue"]) > 255 || mb_strlen($form["segments"]) > 255) {
        $errors["Form"] = "Summary, audience, venue and segments can have at most 255 characters.";
    }

    // Extra rules when the event is submitted
    if ($intent === "submit") {
        if ($form["category"] === "") { $errors["category"] = "Choose an event category."; }
        if (mb_strlen($form["description"]) < 20) { $errors["description"] = "Description needs at least 20 characters."; }
        if ($form["start_date"] === "") { $errors["start_date"] = "Choose the start date."; }
        if ($form["end_date"] === "") { $errors["end_date"] = "Choose the end date."; }
        if ($form["location"] === "") { $errors["location"] = "Choose a location."; }
        if ($form["deadline"] === "") { $errors["deadline"] = "Choose the registration deadline."; }
        if (!isset($errors["end_date"]) && !isset($errors["start_date"]) && $form["end_date"] < $form["start_date"]) {
            $errors["end_date"] = "The end date cannot be before the start date.";
        }
        if (!isset($errors["deadline"]) && $form["end_date"] !== "" && $form["deadline"] > $form["end_date"]) {
            $errors["deadline"] = "The deadline must be on or before the end date.";
        }
        if ($host && $settings["verification"] && $host["verification"] !== "verified") {
            $errors["Form"] = "Your organization must be verified by the admin before you can submit events. You can still save drafts.";
        }
    }

    if (empty($errors)) {
        $status = "draft";
        $submittedAt = null;
        if ($intent === "submit") {
            $status = $settings["review"] ? "pending" : "published";
            $submittedAt = date("Y-m-d H:i:s");
        }
        $data = [
            "org_id" => $host["id"], "created_by" => $me["id"], "title" => $form["title"],
            "summary" => $form["summary"], "category" => $form["category"], "audience" => $form["audience"],
            "description" => $form["description"], "contact_email" => $form["contact"],
            "start_date" => $form["start_date"] ?: null, "end_date" => $form["end_date"] ?: null,
            "location" => $form["location"], "venue" => $form["venue"],
            "deadline" => $form["deadline"] ?: null, "fee" => (float) $form["fee"],
            "link" => $form["link"], "segments" => $form["segments"],
            "status" => $status, "submitted_at" => $submittedAt
        ];
        $ok = $editId ? updateEvent($editId, $data) : createEvent($data) > 0;
        if ($ok) {
            if ($intent === "draft") { setFlash("Draft saved."); }
            elseif ($status === "pending") { setFlash("Event submitted. It will appear after the admin approves it."); }
            else { setFlash("Event published."); }
            header("Location: ../View/organizer-events.php");
            exit;
        }
        $errors["Form"] = "Could not save the event. Try again.";
    }
}

// ----- data for the view (typed values are shown again after an error) -----
if (!isset($form)) {
    $source = $event ?: [];
    $form = [
        "title" => $source["title"] ?? "", "summary" => $source["summary"] ?? "",
        "org_id" => $source["org_id"] ?? 0, "category" => $source["category"] ?? "",
        "audience" => $source["audience"] ?? "", "description" => $source["description"] ?? "",
        "contact" => $source["contact_email"] ?? "", "start_date" => $source["start_date"] ?? "",
        "end_date" => $source["end_date"] ?? "", "location" => $source["location"] ?? "",
        "venue" => $source["venue"] ?? "", "deadline" => $source["registration_deadline"] ?? "",
        "fee" => $source ? $source["fee"] : "0", "link" => $source["registration_link"] ?? "",
        "segments" => $source["segments"] ?? ""
    ];
}
$organizations = getUserOrganizations($me["id"]);
$locations = eventLocations();
$isDraft = !$event || $event["status"] === "draft";
$submitText = $isDraft ? ($settings["review"] ? "Submit for review" : "Publish event") : "Save changes";

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/organizer-create.php"; }
