<?php
// Controller for View/login.php. Actions: login, logout (both POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/login.php";

$action = getAction();

if (isDirectCall(__FILE__) && $action === "logout") {
    postOnly();
    session_unset();
    setcookie(session_name(), "", time() - 3600, "/");
    session_destroy();
    header("Location: ../View/login.php");
    exit;
}

if (isDirectCall(__FILE__) && $action === "login") {
    postOnly();
    $email = textInput($_POST, "email");
    $password = $_POST["password"] ?? "";
    $role = textInput($_POST, "role");

    $account = null;
    if (is_string($password) && $email !== "") {
        $account = authenticateUser($email, $password);
    }

    $error = "";
    if (!$account) {
        $error = "Wrong email or password.";
    } elseif ($account["role"] !== $role) {
        $error = "This account is not a " . $role . " account. Choose the right account type.";
    } elseif ($account["status"] !== "active") {
        $error = "This account is suspended. Please contact the platform administrator.";
    }

    if ($error !== "") {
        setFlash($error, "error");
        $_SESSION["LoginEmail"] = $email;
        $_SESSION["LoginRole"] = $role;
        header("Location: ../View/login.php");
        exit;
    }

    // Success: new session id, then store who is logged in.
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION["UserId"] = $account["id"];
    $_SESSION["Role"] = $account["role"];

    // Cookie: remember the email address for 30 days (never the password).
    if (isset($_POST["remember"])) {
        setcookie("RememberedEmail", $account["email"], time() + 86400 * 30, "/", "", false, true);
    } else {
        setcookie("RememberedEmail", "", time() - 3600, "/", "", false, true);
    }
    header("Location: " . dashboardFor($account["role"]));
    exit;
}

// ----- data for the view -----
// Already logged in: go straight to the workspace.
if (isset($_SESSION["UserId"])) {
    $account = getUser($_SESSION["UserId"]);
    if ($account && $account["status"] === "active") {
        header("Location: " . dashboardFor($account["role"]));
        exit;
    }
}
$flash = takeFlash();
$loginEmail = $_SESSION["LoginEmail"] ?? textInput($_COOKIE, "RememberedEmail");
$loginRole = $_SESSION["LoginRole"] ?? "";
unset($_SESSION["LoginEmail"], $_SESSION["LoginRole"]);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/login.php"; }
