<?php
// Model for View/reset-password.php - Reset password (campusradar_nuha)
require_once __DIR__ . "/Database.php";

function findValidReset($token) {
    return dbRow("SELECT id, user_id FROM " . DB_NUHA . ".password_resets
        WHERE token_hash = ? AND used = 0 AND expires_at > NOW()",
        "s", [hash("sha256", $token)]);
}

function finishReset($resetId, $userId, $hash) {
    $ok = dbRun("UPDATE " . DB_NUHA . ".users SET password_hash = ? WHERE id = ?",
        "si", [$hash, $userId]);
    if ($ok) {
        dbRun("UPDATE " . DB_NUHA . ".password_resets SET used = 1 WHERE user_id = ?",
            "i", [$userId]);
    }
    return $ok;
}
