<?php
// Included at the top of every View and Controller.
// Starts the session and holds the login / CSRF / role checks.
date_default_timezone_set("Asia/Dhaka");
session_name("CampusRadarBDSession");
session_set_cookie_params([
    "path" => "/",
    "httponly" => true, "samesite" => "Lax"
]);
session_start();

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/Model/login.php";

// ---------- CSRF token (hidden field in every POST form) ----------

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function csrfValid() {
    $token = $_POST["csrf"] ?? "";
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function checkCsrf() {
    if (!csrfValid()) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}

// ---------- Login and roles ----------

function dashboardFor($role) {
    if ($role === "admin") { return "../View/admin-overview.php"; }
    if ($role === "organizer") { return "../View/organizer-overview.php"; }
    return "../View/student-overview.php";
}

// Page access: returns the logged-in account row or sends the visitor to login.
function requireLogin() {
    if (!isset($_SESSION["UserId"])) {
        header("Location: ../View/login.php");
        exit;
    }
    $user = getUser($_SESSION["UserId"]);
    if (!$user || $user["status"] !== "active") {
        $_SESSION = [];
        session_regenerate_id(true);
        setFlash("This account is not available.", "error");
        header("Location: ../View/login.php");
        exit;
    }
    header("Cache-Control: no-store");
    return $user;
}

function requireRole($role) {
    $user = requireLogin();
    if ($user["role"] !== $role) {
        http_response_code(403);
        die("Access denied.");
    }
    return $user;
}

// ---------- JSON helpers for AJAX controllers ----------

function jsonOut($data, $code = 200) {
    http_response_code($code);
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    echo json_encode($data);
    exit;
}

// For AJAX GET requests: the visitor must be logged in with this role.
function jsonUser($role) {
    $user = isset($_SESSION["UserId"]) ? getUser($_SESSION["UserId"]) : null;
    if (!$user || $user["status"] !== "active") {
        jsonOut(["error" => "Please log in."], 401);
    }
    if ($user["role"] !== $role) {
        jsonOut(["error" => "Access denied."], 403);
    }
    return $user;
}

// For AJAX POST requests: POST + CSRF token + role.
function jsonPost($role) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        jsonOut(["error" => "POST required."], 405);
    }
    if (!csrfValid()) {
        jsonOut(["error" => "Invalid request. Reload the page."], 403);
    }
    return jsonUser($role);
}

function positiveInt($source, $key) {
    $value = filter_var($source[$key] ?? 0, FILTER_VALIDATE_INT);
    return ($value && $value > 0) ? $value : 0;
}

// ---------- Controller helpers ----------

// True when the browser asked for the controller file itself (a form or AJAX call).
// False when a View includes the controller only to get its data.
function isDirectCall($file) {
    return realpath($_SERVER["SCRIPT_FILENAME"]) === realpath($file);
}

// Every controller works with an "action" (hidden form field or ?action=...)
function getAction() {
    $action = textInput($_POST, "action");
    return $action !== "" ? $action : textInput($_GET, "action");
}
