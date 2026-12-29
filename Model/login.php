<?php
// Model for View/login.php - Sign in: accounts table (campusradar_nuha)
require_once __DIR__ . "/Database.php";

function getUser($id) {
    return dbRow("SELECT id, full_name, email, role, university, status, created_at
        FROM " . DB_NUHA . ".users WHERE id = ?", "i", [$id]);
}

function getUserByEmail($email) {
    return dbRow("SELECT id, full_name, email, role, university, status
        FROM " . DB_NUHA . ".users WHERE email = ?", "s", [$email]);
}

function authenticateUser($email, $password) {
    $account = dbRow("SELECT id, full_name, email, password_hash, role, status
        FROM " . DB_NUHA . ".users WHERE email = ?", "s", [$email]);
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}
