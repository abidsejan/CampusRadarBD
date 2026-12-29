<?php
// Small helper functions used by the views and controllers.

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// "Abid Hasan" -> "AH"
function initials($name) {
    $letters = "";
    foreach (preg_split("/\s+/", trim($name)) as $word) {
        if ($word !== "" && strlen($letters) < 2) {
            $letters .= mb_strtoupper(mb_substr($word, 0, 1));
        }
    }
    return $letters;
}

// Dates come from MySQL as 2027-02-18.
function showDate($date) {
    if (!$date) { return "—"; }
    return date("j M", strtotime($date));
}

function showDateYear($date) {
    if (!$date) { return "—"; }
    return date("j M Y", strtotime($date));
}

function showDateTime($dateTime) {
    return date("j M Y", strtotime($dateTime)) . " &middot; " . date("g:i A", strtotime($dateTime));
}

// 18–19 Feb  /  28 Feb – 2 Mar  /  18 Feb
function dateRange($start, $end) {
    if (!$start) { return "Date to be announced"; }
    if (!$end || $end === $start) { return showDate($start); }
    $a = strtotime($start);
    $b = strtotime($end);
    if (date("Y-m", $a) === date("Y-m", $b)) {
        return date("j", $a) . "–" . date("j M", $b);
    }
    return date("j M", $a) . " – " . date("j M", $b);
}

// "Today", "Yesterday" or a date.
function relativeDate($dateTime) {
    $day = date("Y-m-d", strtotime($dateTime));
    if ($day === date("Y-m-d")) { return "Today"; }
    if ($day === date("Y-m-d", strtotime("-1 day"))) { return "Yesterday"; }
    return date("j M", strtotime($dateTime));
}

// Whole days from today to a date (negative = in the past).
function daysUntil($date) {
    $today = strtotime(date("Y-m-d"));
    return (int) round((strtotime($date) - $today) / 86400);
}

function badge($text, $color) {
    return '<span class="badge ' . e($color) . '">' . e($text) . '</span>';
}

// The coloured band on event cards.
function categoryColor($category) {
    $colors = [
        "Hackathon" => "bg-blue", "Research" => "bg-purple",
        "Robotics" => "bg-orange", "Culture" => "bg-pink",
        "Design" => "bg-lime", "Science" => "bg-blue",
        "Business" => "bg-orange", "Workshop" => "bg-lime",
        "Volunteering" => "bg-pink"
    ];
    return $colors[$category] ?? "bg-blue";
}

// Flash messages: shown once on the next page.
function setFlash($message, $type = "success") {
    $_SESSION["FlashMessage"] = $message;
    $_SESSION["FlashType"] = $type;
}

function takeFlash() {
    $flash = ["message" => $_SESSION["FlashMessage"] ?? "",
              "type" => $_SESSION["FlashType"] ?? "success"];
    unset($_SESSION["FlashMessage"], $_SESSION["FlashType"]);
    return $flash;
}

function validName($name) {
    return mb_strlen($name) >= 2 && mb_strlen($name) <= 100 &&
        preg_match("/^[\\p{L}\\p{M} .'-]+$/u", $name);
}

function validPassword($password) {
    return is_string($password) && strlen($password) >= 8 && strlen($password) <= 72;
}

function validUrl($url) {
    return strlen($url) <= 255 && filter_var($url, FILTER_VALIDATE_URL) &&
        preg_match("/^https?:\\/\\//i", $url);
}

// Cells that start with = + - @ can run as formulas in Excel. A leading ' makes them plain text.
function csvSafe($value) {
    $value = (string) $value;
    if ($value !== "" && strpos("=+-@", $value[0]) !== false) {
        return "'" . $value;
    }
    return $value;
}

// Sends the file headers for a CSV download and returns the output handle.
function startCsv($fileName) {
    header("Content-Type: text/csv; charset=UTF-8");
    header("Content-Disposition: attachment; filename=\"" . $fileName . "\"");
    header("Cache-Control: no-store");
    $out = fopen("php://output", "w");
    fwrite($out, "\xEF\xBB\xBF"); // lets Excel read UTF-8
    return $out;
}

// ---------- Lists and labels (no database) ----------

function eventCategories() {
    return ["Hackathon", "Research", "Robotics", "Culture", "Design",
            "Science", "Business", "Workshop", "Volunteering"];
}

function eventLocations() {
    return ["Dhaka", "Chattogram", "Rajshahi", "Khulna", "Sylhet",
            "Barishal", "Rangpur", "Mymensingh", "Online"];
}

function eventStatusLabel($status) {
    $labels = ["draft" => ["Draft", "grey"],
               "pending" => ["Pending review", "yellow"],
               "published" => ["Published", "green"],
               "flagged" => ["Flagged", "red"],
               "archived" => ["Archived", "grey"]];
    return $labels[$status] ?? ["Draft", "grey"];
}

function isRegistrationOpen($event) {
    if ($event["status"] !== "published") { return false; }
    $last = $event["registration_deadline"] ?: $event["end_date"];
    return $last && daysUntil($last) >= 0;
}

function eventOpenBadge($event) {
    if (!isRegistrationOpen($event)) { return ["Registration closed", "grey"]; }
    $last = $event["registration_deadline"] ?: $event["end_date"];
    $days = daysUntil($last);
    if ($days === 0) { return ["Closes today", "yellow"]; }
    if ($days <= 3) { return ["Closes in " . $days . ($days === 1 ? " day" : " days"), "yellow"]; }
    return ["Registration open", "green"];
}

// ---------- Students ----------

function registrationStatuses() {
    return ["submitted" => ["Submitted", "yellow"],
            "awaiting_payment" => ["Awaiting payment", "yellow"],
            "confirmed" => ["Confirmed", "green"],
            "needs_review" => ["Needs review", "red"],
            "completed" => ["Completed", "green"],
            "cancelled" => ["Cancelled", "grey"]];
}

function registrationLabel($status) {
    $all = registrationStatuses();
    return $all[$status] ?? ["Submitted", "yellow"];
}

function registrationCode($id, $date) {
    return "CR-" . date("Y", strtotime($date)) . "-" . str_pad($id, 6, "0", STR_PAD_LEFT);
}

function verificationLabel($status) {
    $labels = ["verified" => ["Verified", "green"],
               "pending" => ["Pending", "yellow"],
               "needs_info" => ["Needs info", "yellow"]];
    return $labels[$status] ?? ["Pending", "yellow"];
}

function reportReasons() {
    return ["Suspicious link" => "high", "Inappropriate content" => "high",
            "Impersonation" => "medium", "Misleading details" => "medium",
            "Outdated content" => "low", "Other" => "low"];
}

function reportCode($id) {
    return "RPT-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function settingNames() {
    return ["registration", "verification", "expire", "reminders", "review", "online"];
}
