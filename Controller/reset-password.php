<?php
// Controller for View/reset-password.php. Action: update (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/reset-password.php";

$errors = [];
$token = textInput($_POST, "token") ?: textInput($_GET, "token");

if (isDirectCall(__FILE__) && getAction() === "update") {
    postOnly();
    $newpass = $_POST["newpass"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $reset = $token !== "" ? findValidReset($token) : null;
    if (!$reset) {
        setFlash("This reset link is not valid or has expired.", "error");
        header("Location: ../View/forgot-password.php");
        exit;
    }

    if (!validPassword($newpass)) {
        $errors["newpass"] = "Use a password of 8 to 72 characters.";
    } elseif ($newpass !== $confirm) {
        $errors["confirm"] = "The two passwords do not match.";
    }

    if (empty($errors)) {
        if (finishReset($reset["id"], $reset["user_id"], password_hash($newpass, PASSWORD_DEFAULT))) {
            setFlash("Password updated. Please log in.");
            header("Location: ../View/login.php");
            exit;
        }
        $errors["newpass"] = "Could not update the password. Try again.";
    }
}

// ----- data for the view -----
$flash = takeFlash();
$reset = $token !== "" ? findValidReset($token) : null;

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/reset-password.php"; }
