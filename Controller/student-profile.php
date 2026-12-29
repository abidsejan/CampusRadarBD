<?php
// Controller for View/student-profile.php. Actions: profile, preferences, password (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/student-profile.php";
require_once __DIR__ . "/../Model/shared.php";

$me = requireRole("student");
$action = getAction();
$errors = [];
$levels = ["Undergraduate", "Postgraduate", "Diploma", "Higher secondary", "Other"];

if (isDirectCall(__FILE__) && $action === "profile") {
    postOnly();
    $fullname = textInput($_POST, "fullname");
    $email = textInput($_POST, "email");
    $university = textInput($_POST, "university");
    $department = textInput($_POST, "department");
    $level = textInput($_POST, "level");
    $location = textInput($_POST, "location");

    if (!validName($fullname)) {
        $errors["fullname"] = "Enter your full name (letters, spaces, . ' and -).";
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    } elseif (emailExists($email, $me["id"])) {
        $errors["email"] = "Another account already uses this email.";
    }
    if (mb_strlen($university) < 2 || mb_strlen($university) > 150) {
        $errors["university"] = "Enter your university.";
    }
    if (mb_strlen($department) > 100 || mb_strlen($location) > 100) {
        $errors["Form"] = "Department and location can have at most 100 characters.";
    }
    if ($level !== "" && !in_array($level, $levels, true)) {
        $errors["Form"] = "Choose an academic level from the list.";
    }
    if (empty($errors)) {
        if (updateUser($me["id"], $fullname, $email, $university) &&
            saveStudentProfile($me["id"], $department, $level, $location)) {
            setFlash("Profile updated.");
            header("Location: ../View/student-profile.php");
            exit;
        }
        $errors["Form"] = "Could not save your profile. Try again.";
    }
}

if (isDirectCall(__FILE__) && $action === "preferences") {
    postOnly();
    // An unchecked check box is not sent by the browser, so "isset" means ON.
    saveStudentPreferences($me["id"], isset($_POST["deadline"]) ? 1 : 0,
        isset($_POST["recommended"]) ? 1 : 0, isset($_POST["product"]) ? 1 : 0);
    setFlash("Preferences saved.");
    header("Location: ../View/student-profile.php");
    exit;
}

if (isDirectCall(__FILE__) && $action === "password") {
    postOnly();
    $current = $_POST["current"] ?? "";
    $newpass = $_POST["newpass"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    if (!is_string($current) || !password_verify($current, getPasswordHash($me["id"]))) {
        $errors["password"] = "Your current password is not correct.";
    } elseif (!validPassword($newpass)) {
        $errors["password"] = "Use a new password of 8 to 72 characters.";
    } elseif ($newpass !== $confirm) {
        $errors["password"] = "The two new passwords do not match.";
    } else {
        updatePassword($me["id"], password_hash($newpass, PASSWORD_DEFAULT));
        setFlash("Password changed.");
        header("Location: ../View/student-profile.php");
        exit;
    }
}

// ----- data for the view (typed values are shown again after an error) -----
$profile = getStudentProfile($me["id"]);
if ($action !== "profile") { $fullname = $email = $university = $department = $level = $location = null; }
$fullname = $fullname ?? $me["full_name"];
$email = $email ?? $me["email"];
$university = $university ?? $me["university"];
$department = $department ?? $profile["department"];
$level = $level ?? $profile["academic_level"];
$location = $location ?? $profile["location"];

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/student-profile.php"; }
