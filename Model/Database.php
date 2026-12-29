<?php
// One connection to the MySQL server. The four databases are used with
// their full names (for example campusradar_nuha.users), so one connection
// can read from all of them. XAMPP default login: root, empty password.
mysqli_report(MYSQLI_REPORT_OFF);

define("DB_ABID", "campusradar_abid");     // students
define("DB_NUHA", "campusradar_nuha");     // sign in / sign up / reset password
define("DB_SIDDIK", "campusradar_siddik"); // admin
define("DB_NISHAD", "campusradar_nishad"); // organizer

$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed. Start MySQL in XAMPP.");
}
$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+06:00'"); // Bangladesh time

function databaseError() {
    http_response_code(500);
    die("Database operation failed. Did you import all four .sql files?");
}

// Run a SELECT and return all rows as an array.
// $types is the bind_param type string ("s", "i", "si" ...).
function dbRows($sql, $types = "", $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    if ($types !== "") { $stmt->bind_param($types, ...$params); }
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

// Run a SELECT and return only the first row (or null).
function dbRow($sql, $types = "", $params = []) {
    $rows = dbRows($sql, $types, $params);
    return $rows ? $rows[0] : null;
}

// Run INSERT / UPDATE / DELETE. Returns true or false.
function dbRun($sql, $types = "", $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { return false; }
    if ($types !== "") { $stmt->bind_param($types, ...$params); }
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

// The id created by the last INSERT.
function dbInsertId() {
    global $conn;
    return $conn->insert_id;
}
