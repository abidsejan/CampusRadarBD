<?php
// Controller for View/organizer-settings.php. Actions: update, add_member, remove_member (POST)
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/organizer-settings.php";

$me = requireRole("organizer");
$action = getAction();
$errors = [];

$org = getPrimaryOrganization($me["id"]);
if (!$org) { die("No organization found for this account."); }
$isOwner = $org["member_role"] === "owner";

if (isDirectCall(__FILE__) && in_array($action, ["update", "add_member", "remove_member"], true)) {
    postOnly();
    if (!$isOwner || (int) $org["id"] !== positiveInt($_POST, "org_id")) {
        http_response_code(403);
        die("Only the owner can change the organization.");
    }

    if ($action === "update") {
        $form = ["org" => textInput($_POST, "org"), "university" => textInput($_POST, "university"),
            "site" => textInput($_POST, "site"), "email" => textInput($_POST, "email"),
            "social" => textInput($_POST, "social"), "about" => textInput($_POST, "about")];
        if (mb_strlen($form["org"]) < 3 || mb_strlen($form["org"]) > 150) {
            $errors["org"] = "Organization name needs 3 to 150 characters.";
        }
        if (strlen($form["email"]) > 254 || !filter_var($form["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Enter a valid contact email.";
        }
        if ($form["site"] !== "" && !validUrl($form["site"])) {
            $errors["site"] = "The website must start with http:// or https://";
        }
        if ($form["social"] !== "" && !validUrl($form["social"])) {
            $errors["social"] = "The social link must start with http:// or https://";
        }
        if ($form["about"] === "" || mb_strlen($form["about"]) > 500) {
            $errors["about"] = "Write a short description (up to 500 characters).";
        }
        if (mb_strlen($form["university"]) > 150) {
            $errors["Form"] = "University can have at most 150 characters.";
        }
        if (empty($errors)) {
            if (updateOrganization($org["id"], $form["org"], $form["university"], $form["site"],
                $form["email"], $form["social"], $form["about"])) {
                setFlash("Organization settings saved.");
                header("Location: ../View/organizer-settings.php");
                exit;
            }
            $errors["Form"] = "Could not save. Try again.";
        }
    } elseif ($action === "add_member") {
        $email = textInput($_POST, "invite_email");
        $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? getUserByEmail($email) : null;
        if (!$user || $user["role"] !== "organizer" || $user["status"] !== "active") {
            setFlash("No active organizer account uses this email. Ask the person to sign up as an organizer first.", "error");
        } elseif (addOrgMember($org["id"], $user["id"])) {
            setFlash($user["full_name"] . " was added as an editor.");
        } else {
            setFlash("This person is already a member.", "error");
        }
        header("Location: ../View/organizer-settings.php");
        exit;
    } else { // remove_member
        if (removeOrgMember($org["id"], positiveInt($_POST, "user_id"))) { setFlash("Member removed."); }
        else { setFlash("Could not remove this member.", "error"); }
        header("Location: ../View/organizer-settings.php");
        exit;
    }
}

// ----- data for the view -----
$members = getOrgMembers($org["id"]);
$verify = verificationLabel($org["verification"]);
if (!isset($form)) {
    $form = ["org" => $org["name"], "university" => $org["university"], "site" => $org["website"],
        "email" => $org["contact_email"], "social" => $org["social_link"], "about" => $org["description"]];
}

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/organizer-settings.php"; }
