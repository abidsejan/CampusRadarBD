<?php
// Controller for View/register.php. Actions: submit (POST), check_email (AJAX GET -> JSON)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/register.php";
require_once __DIR__ . "/../Model/shared.php";

$action = getAction();

if (isDirectCall(__FILE__) && $action === "check_email") {
    $email = textInput($_GET, "email");
    if ($email === "" || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonOut(["error" => "Invalid email."], 400);
    }
    jsonOut(["exists" => emailExists($email)]);
}

$fullname = $email = $type = $school = $orgname = "";
$errors = [];

if (isDirectCall(__FILE__) && $action === "submit") {
    postOnly();
    $fullname = textInput($_POST, "fullname");
    $email = textInput($_POST, "email");
    $type = textInput($_POST, "type");
    $school = textInput($_POST, "school");
    $orgname = textInput($_POST, "orgname");
    $password = $_POST["password"] ?? "";

    if (!getSetting("registration")) {
        $errors["Form"] = "New registration is switched off by the administrator.";
    }
    if (!validName($fullname)) {
        $errors["fullname"] = "Enter your full name (letters, spaces, . ' and -).";
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    } elseif (emailExists($email)) {
        $errors["email"] = "This email already has an account.";
    }
    if (!in_array($type, ["student", "organizer"], true)) {
        $errors["type"] = "Choose Student or Organizer.";
    }
    if ($type === "organizer" && (mb_strlen($orgname) < 3 || mb_strlen($orgname) > 150)) {
        $errors["orgname"] = "Enter the organization name (3-150 characters).";
    }
    if (mb_strlen($school) < 2 || mb_strlen($school) > 150) {
        $errors["school"] = "Enter your school or university.";
    }
    if (!validPassword($password)) {
        $errors["password"] = "Use a password of 8 to 72 characters.";
    }

    if (empty($errors)) {
        $userId = createUser($fullname, $email, password_hash($password, PASSWORD_DEFAULT), $type, $school);
        if ($userId > 0) {
            if ($type === "student") {
                createStudentProfile($userId);
            } else {
                createOrganization($userId, $orgname, $school, $email);
            }
            setFlash("Account created. Please log in.");
            header("Location: ../View/login.php");
            exit;
        }
        $errors["Form"] = "Could not save the account. Try again.";
    }
}

// ----- data for the view -----
if (isset($_SESSION["UserId"])) {
    header("Location: " . dashboardFor("student"));
    exit;
}
$universities = getUniversities();

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/register.php"; }
