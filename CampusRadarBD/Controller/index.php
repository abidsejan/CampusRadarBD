<?php
// Controller for View/index.php (About page): finds out who is visiting.
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/index.php";

// A logged in visitor gets a button to the workspace instead of "Log in".
$visitor = getVisitor($_SESSION["UserId"] ?? 0);

if (isDirectCall(__FILE__)) { require __DIR__ . "/../View/index.php"; }
