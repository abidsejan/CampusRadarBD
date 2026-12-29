<?php
// Controller for View/admin-organizations.php. Action: verify (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/admin-organizations.php";
require_once __DIR__ . "/../Model/admin-audit.php";

$me = requireRole("admin");

if (isDirectCall(__FILE__) && getAction() === "verify") {
    postOnly();
    $id = positiveInt($_POST, "id");
    $to = textInput($_POST, "to");
    $org = $id ? getOrganization($id) : null;
    if (!$org || !in_array($to, ["verified", "needs_info"], true)) {
        setFlash("Organization not found.", "error");
    } elseif (setVerification($id, $to)) {
        addAudit($me["email"], $to === "verified" ? "Organization verified" : "Organization needs info", $org["name"]);
        setFlash($org["name"] . ($to === "verified" ? " is now verified." : " was marked as needing more information."));
    } else {
        setFlash("Could not save.", "error");
    }
    header("Location: ../View/admin-organizations.php");
    exit;
}

// ----- data for the view -----
$q = textInput($_GET, "q");
$verification = textInput($_GET, "verification");
$orgs = listOrganizations($q, $verification);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/admin-organizations.php"; }
