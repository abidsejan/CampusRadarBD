<?php
// Model for View/forgot-password.php - Forgot password (campusradar_nuha)
require_once __DIR__ . "/Database.php";

function createResetToken($email) {
    $user = dbRow("SELECT id FROM " . DB_NUHA . ".users
        WHERE email = ? AND status = 'active'", "s", [$email]);
    if (!$user) { return null; }
    $token = bin2hex(random_bytes(32));
    $ok = dbRun("INSERT INTO " . DB_NUHA . ".password_resets (user_id, token_hash, expires_at)
        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))",
        "is", [$user["id"], hash("sha256", $token)]);
    return $ok ? $token : null;
}
