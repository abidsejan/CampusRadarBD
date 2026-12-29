<?php
// Controller for View/forgot-password.php. Action: send (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/forgot-password.php";

if (isDirectCall(__FILE__) && getAction() === "send") {
    postOnly();
    $email = textInput($_POST, "email");
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash("Enter a valid email address.", "error");
        $_SESSION["ForgotEmail"] = $email;
        header("Location: ../View/forgot-password.php");
        exit;
    }

    $token = createResetToken($email);
    if ($token === null) {
        setFlash("No active account uses this email.", "error");
        $_SESSION["ForgotEmail"] = $email;
        header("Location: ../View/forgot-password.php");
        exit;
    }

    // LOCAL TESTING ONLY: XAMPP has no mail server, so the reset page opens at once.
    // On a real website, e-mail this link to the user instead of redirecting.
    setFlash("Reset link created. It works for 30 minutes.");
    header("Location: ../View/reset-password.php?token=" . urlencode($token));
    exit;
}

// ----- data for the view -----
$flash = takeFlash();
$email = $_SESSION["ForgotEmail"] ?? "";
unset($_SESSION["ForgotEmail"]);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/forgot-password.php"; }
