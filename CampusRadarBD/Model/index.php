<?php
// Model for View/index.php - the About page only needs to know who is looking.
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/login.php";

function getVisitor($id) {
    return $id ? getUser($id) : null;
}
